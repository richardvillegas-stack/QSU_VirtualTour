// Initialize Laravel Echo with null driver (uses polling/SSE fallback)
// This allows real-time events without requiring an external WebSocket server

window.Echo = {
    channel: function(name) {
        return {
            listen: function(eventName, callback) {
                // Initialize SSE connection for virtual-tours channel
                if (eventName === 'virtual-tour.updated') {
                    initVirtualToursListener(callback);
                }
                return this;
            }
        };
    }
};

function initVirtualToursListener(callback) {
    if (!!window.EventSource) {
        try {
            const es = new EventSource('/api/virtual-tours/stream');
            
            es.onmessage = function(e) {
                // Parse the broadcast data
                try {
                    const data = JSON.parse(e.data);
                    callback(data);
                } catch(err) {
                    // Fallback: just trigger a reload
                    console.log('Virtual tours updated, reloading...');
                    setTimeout(() => location.reload(), 300);
                }
            };
            
            es.onerror = function(err) {
                console.warn('Virtual tours stream error:', err);
                es.close();
                // Retry after 5 seconds
                setTimeout(() => initVirtualToursListener(callback), 5000);
            };
        } catch (err) {
            console.warn('Failed to initialize virtual tours listener:', err);
        }
    } else {
        // Fallback: poll every 5 seconds
        setInterval(() => {
            fetch('/api/virtual-tours')
                .then(r => r.json())
                .then(tours => {
                    callback({ tours: tours });
                });
        }, 5000);
    }
}
