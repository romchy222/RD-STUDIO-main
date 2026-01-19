const themeToggle = document.querySelector('[data-theme-toggle]');
const html = document.documentElement;

const storedTheme = localStorage.getItem('rd-theme');
if (storedTheme) {
  html.setAttribute('data-theme', storedTheme);
}

if (themeToggle) {
  themeToggle.addEventListener('click', () => {
    const current = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', current);
    localStorage.setItem('rd-theme', current);
    themeToggle.textContent = current === 'dark' ? 'Темная тема' : 'Светлая тема';
  });

  const initial = html.getAttribute('data-theme') === 'dark' ? 'Темная тема' : 'Светлая тема';
  themeToggle.textContent = initial;
}

const forms = document.querySelectorAll('[data-validate]');
forms.forEach((form) => {
  form.addEventListener('submit', (event) => {
    const requiredFields = form.querySelectorAll('[data-required]');
    let valid = true;

    requiredFields.forEach((field) => {
      const errorTarget = form.querySelector(`[data-error-for="${field.name}"]`);
      const isCheckbox = field.type === 'checkbox';
      const value = isCheckbox ? field.checked : field.value.trim();

      if (!value) {
        valid = false;
        field.setAttribute('aria-invalid', 'true');
        if (errorTarget) {
          errorTarget.textContent = 'Заполните поле.';
          errorTarget.classList.add('is-error'); 
        }
        return;
      }

      if (field.type === 'email') {
        const isEmail = /\S+@\S+\.\S+/.test(field.value.trim());
        if (!isEmail) {
          valid = false;
          field.setAttribute('aria-invalid', 'true');
          if (errorTarget) {
            errorTarget.textContent = 'Введите корректный email.';
            errorTarget.classList.add('is-error'); 
          }
          return;
        }
      }

      field.removeAttribute('aria-invalid');
      if (errorTarget) {
        errorTarget.textContent = '';
        errorTarget.classList.remove('is-error');
      }
    });

    if (!valid) {
      event.preventDefault();
    }
  });
});

const calcBlocks = document.querySelectorAll('[data-calc]');
calcBlocks.forEach((block) => {
  const typeField = block.querySelector('[data-calc-type]');
  const complexityField = block.querySelector('[data-calc-complexity]');
  const pagesField = block.querySelector('[data-calc-pages]');
  const pagesValue = block.querySelector('[data-calc-pages-value]');
  const deadlineField = block.querySelector('[data-calc-deadline]');
  const optionFields = Array.from(block.querySelectorAll('[data-calc-option]'));
  const listEl = block.querySelector('[data-calc-list]');
  const totalEl = block.querySelector('[data-calc-total]');
  const totalInput = block.querySelector('[data-calc-total-input]');
  const breakdownInput = block.querySelector('[data-calc-breakdown]');
  const optionsInput = block.querySelector('[data-calc-options]');
  const resetBtn = block.querySelector('[data-calc-reset]');

  if (!typeField || !complexityField || !pagesField || !deadlineField || !totalEl) {
    return;
  }

  const basePrices = {
    landing: 50000,
    corporate: 120000,
    shop: 200000,
    app: 320000,
  };

  const complexityMult = {
    basic: 1,
    standard: 1.3,
    advanced: 1.7,
  };

  const deadlineMult = {
    relaxed: 0.9,
    normal: 1,
    fast: 1.4,
  };

  const optionPrices = {
    design: 30000,
    integrations: 50000,
    cms: 40000,
    seo: 25000,
    support: 20000,
  };

  const format = new Intl.NumberFormat('ru-RU');

  const update = () => {
    const base = basePrices[typeField.value] ?? 0;
    const complexity = complexityMult[complexityField.value] ?? 1;
    const pages = Number.parseInt(pagesField.value, 10) || 0;
    const extraPages = Math.max(0, pages - 5);
    const pagesCost = extraPages * 8000;

    const selectedOptions = optionFields.filter((item) => item.checked).map((item) => item.value);
    const optionsCost = selectedOptions.reduce((sum, key) => sum + (optionPrices[key] ?? 0), 0);

    const deadline = deadlineMult[deadlineField.value] ?? 1;
    const subtotal = base * complexity + pagesCost + optionsCost;
    const total = Math.round((subtotal * deadline) / 1000) * 1000;

    if (pagesValue) {
      pagesValue.textContent = String(pages);
    }
    totalEl.textContent = format.format(total);

    const breakdown = {
      base,
      complexity,
      pages,
      pagesCost,
      options: selectedOptions,
      optionsCost,
      deadline,
      total,
    };

    if (totalInput) {
      totalInput.value = String(total);
    }
    if (breakdownInput) {
      breakdownInput.value = JSON.stringify(breakdown);
    }
    if (optionsInput) {
      optionsInput.value = selectedOptions.join(',');
    }

    if (listEl) {
      listEl.innerHTML = `
        <li>База: ${format.format(base)} ₽</li>
        <li>Сложность: ×${complexity}</li>
        <li>Доп. страницы: +${format.format(pagesCost)} ₽</li>
        <li>Опции: +${format.format(optionsCost)} ₽</li>
        <li>Сроки: ×${deadline}</li>
      `;
    }
  };

  const reset = () => {
    typeField.value = 'corporate';
    complexityField.value = 'standard';
    pagesField.value = '8';
    deadlineField.value = 'normal';
    optionFields.forEach((item) => {
      item.checked = false;
    });
    update();
  };

  [typeField, complexityField, pagesField, deadlineField, ...optionFields].forEach((field) => {
    field.addEventListener('input', update);
    field.addEventListener('change', update);
  });

  if (resetBtn) {
    resetBtn.addEventListener('click', reset);
  }

  update();
});
