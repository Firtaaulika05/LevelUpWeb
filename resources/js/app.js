import './bootstrap';

const pointMap = {
    mudah: 50,
    sedang: 75,
    sulit: 100,
};

document.querySelectorAll('[data-difficulty-points]').forEach((select) => {
    const preview = document.querySelector('[data-points-preview]');
    const updatePreview = () => {
        if (preview) {
            preview.textContent = `${pointMap[select.value] ?? 50} XP`;
        }
    };

    select.addEventListener('change', updatePreview);
    updatePreview();
});

document.querySelectorAll('[data-star-rating]').forEach((group) => {
    const radios = [...group.querySelectorAll('input[type="radio"]')];
    const stars = [...group.querySelectorAll('[data-star-value]')];

    const paint = (value) => {
        stars.forEach((star) => {
            const active = Number(star.dataset.starValue) <= value;
            star.classList.toggle('border-yellow-300', active);
            star.classList.toggle('bg-yellow-100', active);
            star.classList.toggle('text-yellow-600', active);
            star.classList.toggle('text-slate-300', !active);
        });
    };

    const checkedValue = () => Number(radios.find((radio) => radio.checked)?.value ?? 0);

    group.addEventListener('mouseover', (event) => {
        const star = event.target.closest('[data-star-value]');
        if (star) {
            paint(Number(star.dataset.starValue));
        }
    });

    group.addEventListener('mouseleave', () => paint(checkedValue()));

    radios.forEach((radio) => {
        radio.addEventListener('change', () => paint(Number(radio.value)));
    });

    paint(checkedValue());
});
