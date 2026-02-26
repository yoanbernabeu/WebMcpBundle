(function () {
    if (!navigator.modelContext) {
        return;
    }

    var configElement = document.getElementById('webmcp-tools-config');
    if (!configElement) {
        return;
    }

    var tools = JSON.parse(configElement.textContent);

    tools.forEach(function (tool) {
        navigator.modelContext.registerTool({
            name: tool.name,
            description: tool.description,
            inputSchema: tool.inputSchema,
            async execute(input) {
                try {
                    var url = tool.url;
                    var pathParams = tool.pathParams || {};

                    for (var [inputName, routeParam] of Object.entries(pathParams)) {
                        url = url.replace('{' + routeParam + '}', input[inputName]);
                    }

                    if (tool.method === 'GET') {
                        var params = new URLSearchParams();
                        for (var [key, value] of Object.entries(input)) {
                            if (!(key in pathParams) && value !== undefined) {
                                params.append(key, value);
                            }
                        }
                        var qs = params.toString();
                        if (qs) {
                            url += '?' + qs;
                        }
                    }

                    var options = { method: tool.method };

                    if (tool.method !== 'GET') {
                        var body = {};
                        for (var [key, value] of Object.entries(input)) {
                            if (!(key in pathParams)) {
                                body[key] = value;
                            }
                        }
                        options.headers = { 'Content-Type': 'application/json' };
                        options.body = JSON.stringify(body);
                    }

                    var response = await fetch(url, options);
                    var data = await response.json();

                    if (!response.ok) {
                        return {
                            content: [{
                                type: 'text',
                                text: JSON.stringify({
                                    error: true,
                                    status: response.status,
                                    message: response.statusText,
                                    data: data
                                })
                            }]
                        };
                    }

                    return {
                        content: [{ type: 'text', text: JSON.stringify(data) }]
                    };
                } catch (e) {
                    return {
                        content: [{
                            type: 'text',
                            text: JSON.stringify({ error: true, message: e.message })
                        }]
                    };
                }
            }
        });
    });
})();
