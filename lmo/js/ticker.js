/**
 * Scrolling text for the ticker addon of Liga Manager Online
 *
 * Every element with the class "marquee" scrolls its content from right to left.
 * The time for one pass is set in the attribute data-duration (milliseconds
 * for a text as wide as the element, default 5000), the start is delayed by
 * one second. The text scrolls without a gap and starts again at the right side.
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
        text.animate(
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
    });
});
