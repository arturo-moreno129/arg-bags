window.addEventListener('load', function () {
    document.body.classList.add('loaded');
});

window.addEventListener('pageshow', function (event) {
    if (event.persisted) {
        document.body.classList.remove('loaded');
        requestAnimationFrame(function () {
            document.body.classList.add('loaded');
        });
    }
});

const cards = document.querySelectorAll('.card-hover img');
cards.forEach((img) => {
    const parent = img.parentElement;
    parent.style.overflow = 'hidden';
    img.style.transition = 'transform 0.35s ease';

    parent.addEventListener('mouseenter', () => {
        img.style.transform = 'scale(1.04)';
    });
    parent.addEventListener('mouseleave', () => {
        img.style.transform = 'scale(1)';
    });
});
