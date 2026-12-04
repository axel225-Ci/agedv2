import React from 'react';
import { createRoot } from 'react-dom/client';
import { Agentation } from 'agentation';

const AgentationTool = () => {
    if (typeof window !== 'undefined' && window.location.hostname.includes('ngrok')) {
        return null;
    }
    return <Agentation />;
};

const container = document.getElementById('agentation-root');

if (container && !(typeof window !== 'undefined' && window.location.hostname.includes('ngrok'))) {
    createRoot(container).render(
        <AgentationTool />
    );
}