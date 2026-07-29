<script>
    function animateCount(target_element, range_start, range_end, count_duration, type='number') {
        const range=range_end-range_start;
        const startTime=performance.now();

        function step(currentTime) {
            const progress=Math.min((currentTime - startTime) / count_duration, 1);
            const value=range_start + range * progress;
            target_element.textContent=type == 'number' ? Math.floor(value) : parseFloat(value.toFixed(2));
            if (progress<1) {
                requestAnimationFrame(step);
            }
        }

        requestAnimationFrame(step);
    }

    function animateProgressBar(target_element, range_start, range_end, progress_duration) {
        const range=range_end - range_start;
        const startTime=performance.now();

        function step(currentTime) {
            const progress=Math.min((currentTime - startTime) / progress_duration, 1);
            const currentWidth=range_start + range * progress;
            target_element.style.width=`${currentWidth}%`;
            if (progress<1) {
                requestAnimationFrame(step);
            }
        }

        requestAnimationFrame(step);
    }

</script>