(function () {
  // Delegation supports scripts loaded before the markup or videos restored by an optimizer.
  if (window.diHomeVideoStoriesReady) return;
  window.diHomeVideoStoriesReady = true;
  document.addEventListener('click', function (event) {
    var button = event.target.closest && event.target.closest('.home-video-story__play');
    if (!button) return;
    var card = button.closest('.home-video-story');
    if (!card) return;
    var video = card.querySelector('video[data-story-video]');
    var status = card.querySelector('[role=status]');
    function showError(message) {
      button.hidden = false;
      if (status) status.textContent = message;
      button.focus();
    }
    if (!video) {
      showError('Video is not ready. Please reload the page and try again.');
      return;
    }
    if (status) status.textContent = '';
    if (!video.getAttribute('src')) {
      if (!video.dataset.src) { showError('This video is currently unavailable.'); return; }
      video.src = video.dataset.src;
    }
    button.hidden = true;
    video.focus();
    try {
      var playing = video.play();
      if (playing) playing.catch(function () { showError('Unable to play. Please try again.'); });
    } catch (error) { showError('Unable to play. Please try again.'); }
  });
  document.addEventListener('play', function (event) {
    if (!event.target.matches || !event.target.matches('video[data-story-video]')) return;
    document.querySelectorAll('video[data-story-video]').forEach(function (other) {
      if (other !== event.target) other.pause();
    });
  }, true);
})();
