document.addEventListener('DOMContentLoaded', () => {
  const questions = document.querySelectorAll('.block-faq-question');

  questions.forEach((question) => {
    const targetId = question.dataset.href;
    const answer = document.getElementById(targetId);
    if (!answer) return;

    question.addEventListener('click', () => {
      const isOpen = question.classList.contains('open');

      questions.forEach((q) => {
        const otherId = q.dataset.href;
        const otherAnswer = document.getElementById(otherId);
        q.classList.remove('open');
        otherAnswer?.classList.remove('open');
      });

      if (!isOpen) {
        question.classList.add('open');
        answer.classList.add('open');
      }
    });
  });
});
