document.documentElement.dataset.boot = new Date().toISOString();

document.querySelectorAll('form[data-api]').forEach((form) => {
  form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const submitter = event.submitter;
    const result = document.querySelector('#result');
    const formData = new FormData(form);

    if (submitter?.name) {
      formData.set(submitter.name, submitter.value);
    }

    if (result) {
      result.classList.add('is-loading');
      result.textContent = '$ executing authorized module...\n$ waiting for API response...';
    }

    try {
      const response = await fetch(form.dataset.api, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
      });
      const data = await response.json();

      if (result) {
        result.classList.remove('is-loading');
        result.textContent = JSON.stringify(data, null, 2);
      }
    } catch (error) {
      if (result) {
        result.classList.remove('is-loading');
        result.textContent = `ERROR: ${error.message}`;
      }
    }
  });
});

document.querySelectorAll('.card-link, .nav-link').forEach((element) => {
  element.addEventListener('pointermove', (event) => {
    const rect = element.getBoundingClientRect();
    element.style.setProperty('--mx', `${event.clientX - rect.left}px`);
    element.style.setProperty('--my', `${event.clientY - rect.top}px`);
  });
});
