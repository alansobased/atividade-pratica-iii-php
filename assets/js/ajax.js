document.querySelectorAll('.curtir-btn').forEach(btn => {
    btn.addEventListener('click', async function(e) {
        e.preventDefault();
        const postId = this.dataset.postId;
        const res = await fetch('index.php?rota=curtir', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `post_id=${postId}`
        });
        const data = await res.json();
        if (data.curtiu !== undefined) {
            const heartIcon = this.querySelector('.heart-icon');
            const countSpan = this.querySelector('.curtidas-count');
            if (data.curtiu) {
                heartIcon.classList.add('text-red-600', 'fill-current');
                heartIcon.classList.remove('fill-none');
            } else {
                heartIcon.classList.remove('text-red-600', 'fill-current');
                heartIcon.classList.add('fill-none');
            }
            countSpan.innerText = data.curtidas;
        }
    });
});