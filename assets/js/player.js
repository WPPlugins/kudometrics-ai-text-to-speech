/**
 * Frontend Player Logic & Web Speech Engine for AI TTS Player
 */
(function() {
    'use strict';

    function initPlayer(playerEl) {
        var mode = playerEl.getAttribute('data-mode');
        var playBtn = playerEl.querySelector('.ai-tts-play-btn');
        var playIcon = playerEl.querySelector('.ai-tts-icon-play');
        var pauseIcon = playerEl.querySelector('.ai-tts-icon-pause');
        var currentTimeEl = playerEl.querySelector('.ai-tts-current-time');
        var durationEl = playerEl.querySelector('.ai-tts-duration');
        var seekSlider = playerEl.querySelector('.ai-tts-seek-slider');
        var speedBtn = playerEl.querySelector('.ai-tts-speed-btn');
        var speedDropdown = playerEl.querySelector('.ai-tts-speed-dropdown');
        var volumeBtn = playerEl.querySelector('.ai-tts-volume-btn');
        var volHighIcon = playerEl.querySelector('.ai-tts-icon-vol-high');
        var volLowIcon = playerEl.querySelector('.ai-tts-icon-vol-low');
        var volMuteIcon = playerEl.querySelector('.ai-tts-icon-vol-mute');
        var volBars = playerEl.querySelectorAll('.ai-tts-vol-bar');
        var volMinusBtn = playerEl.querySelector('.ai-tts-vol-minus');
        var volPlusBtn = playerEl.querySelector('.ai-tts-vol-plus');
        var volContainer = playerEl.querySelector('.ai-tts-volume-stepped');
        var currentSpeed = 1.0;
        var currentVolume = 1.0;
        var previousVolume = 1.0;
        var isMuted = false;
        var audio = playerEl.querySelector('.ai-tts-native-audio');
        var onVolumeChanged = null;

        function getTrackColor() {
            var isCustom = playerEl.classList.contains('ai-tts-theme-custom');
            if (isCustom) {
                var computedTrack = window.getComputedStyle(playerEl).getPropertyValue('--ai-tts-track').trim();
                if (computedTrack) return computedTrack;
            }
            var isDark = playerEl.classList.contains('ai-tts-theme-dark') || !!playerEl.closest('.ai-tts-theme-dark');
            return isDark ? '#334155' : '#e2e8f0';
        }

        function getAccentColor() {
            var isCustom = playerEl.classList.contains('ai-tts-theme-custom');
            if (isCustom) {
                var computedAccent = window.getComputedStyle(playerEl).getPropertyValue('--ai-tts-accent').trim();
                if (computedAccent) return computedAccent;
            }
            return '#2563eb';
        }

        function updateSeekFill(pct) {
            if (!seekSlider) return;
            pct = Math.max(0, Math.min(100, pct || 0));
            var trackColor = getTrackColor();
            var accentColor = getAccentColor();
            seekSlider.style.background = 'linear-gradient(to right, ' + accentColor + ' 0%, ' + accentColor + ' ' + pct + '%, ' + trackColor + ' ' + pct + '%, ' + trackColor + ' 100%)';
        }

        function updateVolumeUI(vol) {
            currentVolume = Math.max(0, Math.min(1.0, (vol !== undefined ? vol : currentVolume)));
            var effectiveVol = isMuted ? 0 : currentVolume;

            // Update stepped bars (1 to 5)
            if (volBars && volBars.length) {
                volBars.forEach(function(bar) {
                    var level = parseFloat(bar.getAttribute('data-level')) || 0;
                    if (!isMuted && effectiveVol >= (level - 0.05)) {
                        bar.classList.add('active');
                    } else {
                        bar.classList.remove('active');
                    }
                });
            }

            if (volContainer) {
                volContainer.setAttribute('aria-valuenow', Math.round(effectiveVol * 100));
            }

            // Update speaker icon
            if (!volHighIcon || !volLowIcon || !volMuteIcon) return;
            if (effectiveVol === 0 || isMuted) {
                volHighIcon.style.display = 'none';
                volLowIcon.style.display = 'none';
                volMuteIcon.style.display = 'block';
            } else if (effectiveVol <= 0.5) {
                volHighIcon.style.display = 'none';
                volLowIcon.style.display = 'block';
                volMuteIcon.style.display = 'none';
            } else {
                volHighIcon.style.display = 'block';
                volLowIcon.style.display = 'none';
                volMuteIcon.style.display = 'none';
            }
        }

        function applyVolume(val) {
            val = Math.max(0, Math.min(1.0, val));
            currentVolume = val;
            isMuted = (val === 0);
            if (val > 0) {
                previousVolume = val;
            }
            if (audio) {
                audio.volume = currentVolume;
                audio.muted = isMuted;
            }
            if (onVolumeChanged) {
                onVolumeChanged(isMuted ? 0 : currentVolume);
            }
            updateVolumeUI(currentVolume);
        }

        // Stepped Volume Bars Click Handler
        if (volBars && volBars.length) {
            volBars.forEach(function(bar) {
                bar.addEventListener('click', function(e) {
                    e.stopPropagation();
                    var lvl = parseFloat(this.getAttribute('data-level')) || 1.0;
                    applyVolume(lvl);
                });
            });
        }

        // Minus (-) Volume Handler
        if (volMinusBtn) {
            volMinusBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                var cur = isMuted ? 0 : currentVolume;
                var next = Math.max(0, Math.round((cur - 0.2) * 10) / 10);
                applyVolume(next);
            });
        }

        // Plus (+) Volume Handler
        if (volPlusBtn) {
            volPlusBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                var cur = isMuted ? 0 : currentVolume;
                var next = Math.min(1.0, Math.round((cur + 0.2) * 10) / 10);
                if (next === 0) next = 0.2;
                applyVolume(next);
            });
        }

        // Speaker Mute / Unmute Toggle
        if (volumeBtn) {
            volumeBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (isMuted || currentVolume === 0) {
                    isMuted = false;
                    var restoredVol = (previousVolume > 0 ? previousVolume : 1.0);
                    applyVolume(restoredVol);
                } else {
                    previousVolume = (currentVolume > 0 ? currentVolume : 1.0);
                    isMuted = true;
                    if (audio) {
                        audio.muted = true;
                        audio.volume = 0;
                    }
                    if (onVolumeChanged) {
                        onVolumeChanged(0);
                    }
                    updateVolumeUI(0);
                }
            });
        }

        updateSeekFill(0);
        updateVolumeUI(1.0);

        function formatTime(seconds) {
            var mins = Math.floor(seconds / 60) || 0;
            var secs = Math.floor(seconds % 60) || 0;
            return mins + ':' + (secs < 10 ? '0' : '') + secs;
        }

        // Toggle Speed Dropdown
        if (speedBtn && speedDropdown) {
            speedBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                var isHidden = speedDropdown.style.display === 'none';
                speedDropdown.style.display = isHidden ? 'flex' : 'none';
            });

            document.addEventListener('click', function() {
                speedDropdown.style.display = 'none';
            });
        }

        if (mode === 'audio') {
            if (!audio) return;

            function setPlayingUI(isPlaying) {
                if (isPlaying) {
                    playIcon.style.display = 'none';
                    pauseIcon.style.display = 'block';
                    playBtn.setAttribute('aria-label', (window.aiTtsPlayerI18n && window.aiTtsPlayerI18n.pause) || 'Pause audio narration');
                } else {
                    playIcon.style.display = 'block';
                    pauseIcon.style.display = 'none';
                    playBtn.setAttribute('aria-label', (window.aiTtsPlayerI18n && window.aiTtsPlayerI18n.play) || 'Play audio narration');
                }
            }

            playBtn.addEventListener('click', function() {
                if (audio.paused) {
                    audio.play();
                } else {
                    audio.pause();
                }
            });

            audio.addEventListener('play', function() { setPlayingUI(true); });
            audio.addEventListener('pause', function() { setPlayingUI(false); });
            audio.addEventListener('ended', function() {
                setPlayingUI(false);
                seekSlider.value = 0;
                updateSeekFill(0);
                currentTimeEl.textContent = '0:00';
            });

            audio.addEventListener('loadedmetadata', function() {
                if (audio.duration && !isNaN(audio.duration)) {
                    durationEl.textContent = formatTime(audio.duration);
                }
            });

            audio.addEventListener('timeupdate', function() {
                if (audio.duration) {
                    var pct = (audio.currentTime / audio.duration) * 100;
                    seekSlider.value = pct;
                    updateSeekFill(pct);
                    currentTimeEl.textContent = formatTime(audio.currentTime);
                }
            });

            seekSlider.addEventListener('input', function() {
                var val = parseFloat(seekSlider.value) || 0;
                updateSeekFill(val);
                if (audio.duration) {
                    var seekTo = (val / 100) * audio.duration;
                    audio.currentTime = seekTo;
                    currentTimeEl.textContent = formatTime(seekTo);
                }
            });

            if (speedDropdown) {
                speedDropdown.querySelectorAll('button').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        var spd = parseFloat(this.getAttribute('data-speed'));
                        currentSpeed = spd;
                        audio.playbackRate = spd;
                        speedBtn.textContent = spd + 'x';
                        speedDropdown.querySelectorAll('button').forEach(function(b) { b.classList.remove('active'); });
                        this.classList.add('active');
                        speedDropdown.style.display = 'none';
                    });
                });
            }
        } else if (mode === 'webspeech') {
            // Web Speech API Native Synthesis
            var text = playerEl.getAttribute('data-speech-text') || '';
            var synth = window.speechSynthesis;

            if (!synth) {
                currentTimeEl.textContent = (window.aiTtsPlayerI18n && window.aiTtsPlayerI18n.unsupported) || 'Web Speech unsupported';
                playBtn.disabled = true;
                return;
            }

            var words = text.split(/\s+/).filter(Boolean);
            var estimatedSeconds = Math.max(1, Math.round(words.length / 2.5));
            durationEl.textContent = formatTime(estimatedSeconds);
            currentTimeEl.textContent = '0:00';

            var isPaused = false;
            var isSpeaking = false;
            var speechTimer = null;
            var currentElapsedSeconds = 0;
            var currentCharOffset = 0;
            var currentSpokenCharIndex = 0;
            var availableVoices = [];
            var activeUtterance = null;
            var volumeChangeTimeout = null;

            function findWordBoundary(index) {
                if (!text || index <= 0) return 0;
                if (index >= text.length) return 0;
                var spaceIndex = text.lastIndexOf(' ', index);
                if (spaceIndex !== -1 && (index - spaceIndex) < 25) {
                    return spaceIndex + 1;
                }
                return index;
            }

            onVolumeChanged = function(effectiveVol) {
                if (activeUtterance) {
                    activeUtterance.volume = effectiveVol;
                }
                if (isSpeaking && !isPaused) {
                    if (effectiveVol === 0 || isMuted) {
                        if (volumeChangeTimeout) clearTimeout(volumeChangeTimeout);
                        if (activeUtterance) {
                            activeUtterance.onend = null;
                            activeUtterance.onerror = null;
                            activeUtterance.onboundary = null;
                            activeUtterance.onstart = null;
                        }
                        synth.cancel();
                        stopTimer();
                    } else {
                        if (volumeChangeTimeout) {
                            clearTimeout(volumeChangeTimeout);
                        }
                        volumeChangeTimeout = setTimeout(function() {
                            var restartChar = findWordBoundary(currentSpokenCharIndex);
                            startSpeaking(restartChar);
                        }, 70);
                    }
                }
            };

            function loadVoices() {
                availableVoices = synth.getVoices();
            }
            loadVoices();
            if (speechSynthesis.onvoiceschanged !== undefined) {
                speechSynthesis.onvoiceschanged = loadVoices;
            }

            function setWebSpeechPlayingUI(isPlaying) {
                if (isPlaying) {
                    playIcon.style.display = 'none';
                    pauseIcon.style.display = 'block';
                    playBtn.setAttribute('aria-label', (window.aiTtsPlayerI18n && window.aiTtsPlayerI18n.pause) || 'Pause audio narration');
                } else {
                    playIcon.style.display = 'block';
                    pauseIcon.style.display = 'none';
                    playBtn.setAttribute('aria-label', (window.aiTtsPlayerI18n && window.aiTtsPlayerI18n.play) || 'Play audio narration');
                }
            }

            function startTimer() {
                stopTimer();
                speechTimer = setInterval(function() {
                    if (!synth.speaking || synth.paused || isPaused) return;
                    currentElapsedSeconds += (0.25 * currentSpeed);
                    if (currentElapsedSeconds >= estimatedSeconds) {
                        currentElapsedSeconds = estimatedSeconds;
                    }
                    var fraction = Math.min(1.0, currentElapsedSeconds / estimatedSeconds);
                    currentSpokenCharIndex = Math.min(text.length, Math.floor(fraction * text.length));
                    var pct = fraction * 100;
                    seekSlider.value = pct;
                    updateSeekFill(pct);
                    currentTimeEl.textContent = formatTime(Math.round(currentElapsedSeconds));
                }, 250);
            }

            function stopTimer() {
                if (speechTimer) {
                    clearInterval(speechTimer);
                    speechTimer = null;
                }
            }

            function startSpeaking(offset) {
                if (activeUtterance) {
                    activeUtterance.onend = null;
                    activeUtterance.onerror = null;
                    activeUtterance.onboundary = null;
                    activeUtterance.onstart = null;
                }
                synth.cancel();
                stopTimer();

                currentCharOffset = Math.max(0, Math.min(text.length, offset || 0));
                currentSpokenCharIndex = currentCharOffset;
                if (currentCharOffset >= text.length) {
                    currentCharOffset = 0;
                    currentSpokenCharIndex = 0;
                    currentElapsedSeconds = 0;
                } else {
                    currentElapsedSeconds = (currentCharOffset / text.length) * estimatedSeconds;
                }

                var remainingText = text.substring(currentCharOffset);
                if (!remainingText.trim()) {
                    currentCharOffset = 0;
                    currentSpokenCharIndex = 0;
                    currentElapsedSeconds = 0;
                    seekSlider.value = 0;
                    updateSeekFill(0);
                    currentTimeEl.textContent = '0:00';
                    setWebSpeechPlayingUI(false);
                    activeUtterance = null;
                    return;
                }

                var pct = Math.min(100, (currentElapsedSeconds / estimatedSeconds) * 100);
                seekSlider.value = pct;
                updateSeekFill(pct);
                currentTimeEl.textContent = formatTime(Math.round(currentElapsedSeconds));

                var utterance = new SpeechSynthesisUtterance(remainingText);
                activeUtterance = utterance;
                utterance.rate = currentSpeed;
                utterance.volume = isMuted ? 0 : currentVolume;

                var gender = playerEl.getAttribute('data-speech-gender') || 'female';
                if (availableVoices && availableVoices.length > 0) {
                    var chosenVoice = null;
                    if (gender === 'female') {
                        chosenVoice = availableVoices.find(function(v) {
                            var n = v.name.toLowerCase();
                            return n.includes('female') || n.includes('zira') || n.includes('samantha') || n.includes('victoria') || n.includes('karen') || n.includes('veena') || n.includes('kavya') || n.includes('lekha') || n.includes('heera') || (n.includes('natural') && !n.includes('guy'));
                        });
                        utterance.pitch = chosenVoice ? 1.05 : 1.15;
                    } else if (gender === 'male') {
                        chosenVoice = availableVoices.find(function(v) {
                            var n = v.name.toLowerCase();
                            return n.includes('male') || n.includes('david') || n.includes('george') || n.includes('alex') || n.includes('daniel') || n.includes('valluvar') || n.includes('guy');
                        });
                        utterance.pitch = chosenVoice ? 0.95 : 0.85;
                    }
                    if (chosenVoice) {
                        utterance.voice = chosenVoice;
                    }
                } else {
                    if (gender === 'female') utterance.pitch = 1.15;
                    else if (gender === 'male') utterance.pitch = 0.85;
                }

                utterance.onstart = function() {
                    isSpeaking = true;
                    isPaused = false;
                    setWebSpeechPlayingUI(true);
                    startTimer();
                };

                utterance.onboundary = function(e) {
                    if (e.charIndex !== undefined && text.length > 0) {
                        var absChar = currentCharOffset + e.charIndex;
                        currentSpokenCharIndex = absChar;
                        var fraction = Math.min(1.0, absChar / text.length);
                        currentElapsedSeconds = fraction * estimatedSeconds;
                        var pct = fraction * 100;
                        seekSlider.value = pct;
                        updateSeekFill(pct);
                        currentTimeEl.textContent = formatTime(Math.round(currentElapsedSeconds));
                    }
                };

                utterance.onend = function() {
                    if (activeUtterance !== utterance) return;
                    stopTimer();
                    isSpeaking = false;
                    isPaused = false;
                    currentCharOffset = 0;
                    currentSpokenCharIndex = 0;
                    currentElapsedSeconds = 0;
                    seekSlider.value = 0;
                    updateSeekFill(0);
                    currentTimeEl.textContent = '0:00';
                    setWebSpeechPlayingUI(false);
                    activeUtterance = null;
                };

                utterance.onerror = function(e) {
                    if (activeUtterance !== utterance) return;
                    if (e && (e.error === 'interrupted' || e.error === 'canceled')) {
                        return;
                    }
                    stopTimer();
                    isSpeaking = false;
                    isPaused = false;
                    setWebSpeechPlayingUI(false);
                    activeUtterance = null;
                };

                synth.speak(utterance);
            }

            playBtn.addEventListener('click', function() {
                if (isSpeaking && !isPaused && synth.speaking) {
                    synth.pause();
                    isPaused = true;
                    stopTimer();
                    setWebSpeechPlayingUI(false);
                    return;
                }

                if (isPaused) {
                    isPaused = false;
                    setWebSpeechPlayingUI(true);
                    if (synth.paused) {
                        synth.resume();
                        startTimer();
                    } else {
                        var resumeChar = findWordBoundary(currentSpokenCharIndex);
                        startSpeaking(resumeChar);
                    }
                    return;
                }

                startSpeaking(currentSpokenCharIndex || 0);
            });

            seekSlider.addEventListener('input', function() {
                var val = parseFloat(seekSlider.value) || 0;
                updateSeekFill(val);
                var previewSec = (val / 100) * estimatedSeconds;
                currentTimeEl.textContent = formatTime(Math.round(previewSec));
            });

            seekSlider.addEventListener('change', function() {
                var val = parseFloat(seekSlider.value) || 0;
                currentCharOffset = Math.floor((val / 100) * text.length);
                currentSpokenCharIndex = currentCharOffset;
                currentElapsedSeconds = (val / 100) * estimatedSeconds;
                currentTimeEl.textContent = formatTime(Math.round(currentElapsedSeconds));
                if (isSpeaking && !isPaused) {
                    startSpeaking(currentCharOffset);
                }
            });

            if (speedDropdown) {
                speedDropdown.querySelectorAll('button').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        var spd = parseFloat(this.getAttribute('data-speed'));
                        currentSpeed = spd;
                        speedBtn.textContent = spd + 'x';
                        speedDropdown.querySelectorAll('button').forEach(function(b) { b.classList.remove('active'); });
                        this.classList.add('active');
                        speedDropdown.style.display = 'none';
                        if (isSpeaking && !isPaused) {
                            var restartChar = findWordBoundary(currentSpokenCharIndex);
                            startSpeaking(restartChar);
                        }
                    });
                });
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.ai-tts-player-wrapper').forEach(initPlayer);
    });
})();
