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
      result.textContent = 'Scan en cours...';
    }

    try {
      const response = await fetch(form.dataset.api, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
      });
      const data = await response.json();

      if (result) {
        result.textContent = JSON.stringify(data, null, 2);
      }
    } catch (error) {
      if (result) {
        result.textContent = `Erreur: ${error.message}`;
      }
    }
  });
});
