/**
 * Scrolling text for the ticker addon of Liga Manager Online
 *
 * Every element with the class "marquee" scrolls its content from right to left.
 * The time for one pass is set in the attribute data-duration (milliseconds
 * for a text as wide as the element, default 5000), the start is delayed by
 * one second. The text scrolls without a gap and starts again at the right side.
 * The scrolling stops while the mouse is over the text and is switched off for
 * visitors who prefer reduced motion.
 *
 * @package ticker
 * @author  Dietmar Kersting
 */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.marquee').forEach(function (container) {
        const text = document.createElement('div');

        text.style.display = 'inline-block';
        text.style.whiteSpace = 'nowrap';
        while (container.firstChild) {
            text.appendChild(container.firstChild);
        }
        container.appendChild(text);

        const containerWidth = container.clientWidth;
        const textWidth = text.offsetWidth;
        const baseDuration = parseInt(container.getAttribute('data-duration'), 10) || 5000;

        if (containerWidth === 0 || typeof text.animate !== 'function') {
            return;
        }
        // Wer Bewegung reduziert haben möchte (Systemeinstellung), bekommt den Text ohne Laufschrift zum Scrollen
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            container.style.overflowX = 'auto';
            return;
        }
        const animation = text.animate(
            [
                {transform: 'translateX(' + containerWidth + 'px)'},
                {transform: 'translateX(-' + textWidth + 'px)'}
            ],
            {
                duration: (textWidth + containerWidth) / containerWidth * baseDuration,
                delay: 1000,
                iterations: Infinity,
                easing: 'linear',
                fill: 'backwards'
            }
        );
        // Beim Darüberfahren oder Fokussieren anhalten, damit man lesen kann
        container.addEventListener('mouseenter', function () {
            animation.pause();
        });
        container.addEventListener('mouseleave', function () {
            animation.play();
        });
    });
});
