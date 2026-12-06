/* Reusable announcement speaker. Stores nothing; PHP records the call first. */
(function () {
  'use strict';
  let currentCall = 0;
  function speakRepeatedly(text, repeats = 2) {
    const count = Number(repeats);
    if (!Number.isInteger(count) || count < 1 || count > 10) {
      throw new Error('Choose 1 to 10 announcement repeats.');
    }
    if (!('speechSynthesis' in window)) {
      if (typeof tell === 'function') tell('Voice playback is not available in this browser.', 'error');
      return;
    }
    window.speechSynthesis.cancel();
    const thisCall = ++currentCall;
    let spoken = 0;
    function next() {
      if (thisCall !== currentCall || spoken >= count) return;
      spoken += 1;
      const phrase = new SpeechSynthesisUtterance(String(text));
      phrase.lang = 'en-PH';
      phrase.rate = 0.9;
      phrase.onend = next;
      phrase.onerror = () => {
        if (typeof tell === 'function') tell('Voice playback was interrupted.', 'error');
      };
      window.speechSynthesis.speak(phrase);
    }
    next();
  }
  window.havilahAnnounce = speakRepeatedly;
})();
