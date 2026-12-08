// Backend fluid → MCP: „New key“ opens the form in the core dialog (rex.dialog). The fields belong to the hidden form
// #fluid-mcp-create (form attribute), so the dialog's own <form method="dialog"> doesn't get in the way.
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-fluid-mcp-new]');
    if (!button || !window.rex?.dialog) {
        return;
    }
    const form = document.getElementById('fluid-mcp-create');
    const template = document.getElementById('fluid-mcp-new');
    if (!form || !template) {
        return;
    }
    const {body} = window.rex.dialog({
        title: button.dataset.title,
        content: template.content.cloneNode(true),
        buttons: [
            {label: window.rex.i18n?.dialog_cancel ?? 'Cancel', value: 'cancel'},
            {
                label: button.dataset.submit,
                value: 'create',
                primary: true,
                onClick: (e) => {
                    e.preventDefault();   // the dialog stays open until the browser has accepted the fields
                    if (form.reportValidity()) {
                        form.requestSubmit();
                    }
                },
            },
        ],
    });
    body.querySelector('input, select')?.focus();
});
