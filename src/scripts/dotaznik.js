document.addEventListener('DOMContentLoaded', () => {
  const slot = document.querySelector('.form__decline-slot');
  const decline = document.getElementById('dotaznik-odmitnout');

  if (!slot || !decline) {
    return;
  }

  const flee = () => {
    if (!decline.classList.contains('button--flee')) {
      const rect = decline.getBoundingClientRect();
      slot.style.width = rect.width + 'px';
      slot.style.height = rect.height + 'px';
      decline.classList.add('button--flee');
    }

    const maxLeft = Math.max(0, document.documentElement.clientWidth - decline.offsetWidth);
    const maxTop = Math.max(0, document.documentElement.scrollHeight - decline.offsetHeight);

    decline.style.left = Math.random() * maxLeft + 'px';
    decline.style.top = Math.random() * maxTop + 'px';
  };

  decline.addEventListener('pointerenter', flee);
  decline.addEventListener('pointerdown', (event) => {
    event.preventDefault();
    flee();
  });
  decline.addEventListener('focus', flee);
});
