document.addEventListener('DOMContentLoaded', () => {
  initCommentForms();

  document.addEventListener('submit', async e => {
    const form = e.target;
    if (!form.classList.contains('delete-comment-form')) return;

    e.preventDefault();

    const commentId = form.dataset.commentId;
    const commentBlock = form.closest('.comment');
    const commentsContainer = form.closest('.comments');
    const noCommentsText = commentsContainer.querySelector('.no-comments');

    try {
      const res = await fetch('route.php?action=delete_comment', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `comment_id=${encodeURIComponent(commentId)}`
      });

      const data = await res.json();

      if (data.success) {
        commentBlock.remove();

        const remaining = commentsContainer.querySelectorAll('.comment');
        if (remaining.length === 0) {
          if (noCommentsText) {
            noCommentsText.style.display = 'block';
          } else {
            noCommentsText = document.createElement('p');
            noCommentsText.className = 'no-comments';
            noCommentsText.textContent = 'No comments yet.';
            commentsContainer.appendChild(noCommentsText);
          }
        }
      }
    } catch (err) {
      console.error('Network error while deleting comment');
    }
  });

  function initCommentForms() {
    document.querySelectorAll('.comment-form').forEach(form => {
      form.addEventListener('submit', async e => {
        e.preventDefault();

        const imageId = form.dataset.imageId;
        const text = form.querySelector('textarea').value.trim();
        const commentsContainer = form.closest('.image-block').querySelector('.comments');
        const noCommentsText = commentsContainer.querySelector('.no-comments');

        if (!text) return;

        try {
          const res = await fetch('route.php?action=add_comment', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `image_id=${encodeURIComponent(imageId)}&text=${encodeURIComponent(text)}`
          });

          const data = await res.json();

          if (data.success) {
            const temp = document.createElement('div');
            temp.innerHTML = data.html;
            const newComment = temp.firstElementChild;
            commentsContainer.appendChild(newComment);

            form.reset();
            if (noCommentsText) {
              noCommentsText.style.display = 'none';
            }
          }
        } catch (err) {
          console.error('Network error while adding comment');
        }
      });
    });
  }
});





