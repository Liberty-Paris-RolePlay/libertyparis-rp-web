<style>
    img, picture, svg image {
        -webkit-user-drag: none;
        -webkit-user-select: none;
        user-select: none;
    }
</style>
<script>
    // Un lien qui contient une image peut lui-même devenir la source du glissement.
    document.addEventListener('dragstart', function (event) {
        const target = event.target;
        if (!(target instanceof Element)) return;

        if (target.closest('img, picture, svg image') || target.closest('a[href]')?.querySelector('img, picture, svg')) {
            event.preventDefault();
        }
    }, true);
</script>
