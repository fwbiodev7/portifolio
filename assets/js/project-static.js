(() => {
    const id = new URLSearchParams(location.search).get('id');
    const template = /^\d+$/.test(id || '') ? document.getElementById(`project-${id}`) : null;
    if (template instanceof HTMLTemplateElement) {
        const content = document.getElementById('static-project-content');
        content.append(template.content.cloneNode(true));
        document.title = `${content.querySelector('[data-project-title]').dataset.projectTitle} | ${document.querySelector('.wordmark').dataset.profileName}`;
        const summary = content.querySelector('.detail-heading > p:last-child')?.textContent;
        if (summary) document.querySelector('meta[name="description"]').content = summary;
    } else {
        const error = document.getElementById('project-not-found');
        error.hidden = false;
        error.id = 'conteudo';
        error.setAttribute('role', 'main');
        document.title = 'Projeto não encontrado';
    }
    document.querySelectorAll('template[id^="project-"]').forEach(item => item.remove());
})();
