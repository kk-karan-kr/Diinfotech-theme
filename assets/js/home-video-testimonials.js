document.querySelectorAll('.home-video-story').forEach(function(card){
  var video=card.querySelector('video'), button=card.querySelector('button'), status=card.querySelector('[role=status]');
  button.addEventListener('click',function(){
    status.textContent='';
    if(!video.getAttribute('src')) video.src=video.dataset.src;
    button.hidden=true;
    video.focus();
    var playing=video.play();
    if(playing) playing.catch(function(){button.hidden=false;status.textContent='Unable to play. Please try again.';button.focus();});
  });
  video.addEventListener('play',function(){document.querySelectorAll('[data-story-video]').forEach(function(other){if(other!==video) other.pause();});});
});
