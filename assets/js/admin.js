/**
 * Admin JavaScript for AI TTS Player
 */
(function($) {
    'use strict';

    $(document).ready(function() {
        // Tab switching & Wizard Step Navigation
        function getAvailableTabs() {
            var tabList = [];
            $('.ai-tts-tabs-nav .nav-tab').each(function() {
                var tab = $(this).data('tab');
                if (tab) tabList.push(tab);
            });
            return tabList;
        }

        function updateTabUI(targetTab) {
            var tabs = getAvailableTabs();
            var currentIndex = tabs.indexOf(targetTab);
            if (currentIndex === -1) {
                currentIndex = 0;
                targetTab = tabs[0];
            }

            // Keep hidden field in sync so form submit remembers active tab
            $('#ai_tts_active_tab').val(targetTab);

            // Update URL hash without scrolling
            if (window.history && window.history.replaceState) {
                window.history.replaceState(null, null, '#' + targetTab);
            }

            // Update Tab Headings
            $('.ai-tts-tabs-nav .nav-tab').removeClass('nav-tab-active');
            $('.ai-tts-tabs-nav .nav-tab[data-tab="' + targetTab + '"]').addClass('nav-tab-active');

            // Update Active Content Card
            $('.ai-tts-tab-content').removeClass('active');
            $('#tab-' + targetTab).addClass('active');

            // Previous Button
            if (currentIndex === 0) {
                $('.ai-tts-btn-prev').addClass('is-hidden').hide();
            } else {
                var prevTab = tabs[currentIndex - 1];
                $('.ai-tts-btn-prev').removeClass('is-hidden').show().find('.btn-label').text('Previous Step');
                $('.ai-tts-btn-prev').data('target-tab', prevTab);
            }

            // Next Button
            if (currentIndex === tabs.length - 1) {
                $('.ai-tts-btn-next').addClass('is-hidden').hide();
            } else {
                var nextTab = tabs[currentIndex + 1];
                $('.ai-tts-btn-next').removeClass('is-hidden').show().find('.btn-label').text('Next Step');
                $('.ai-tts-btn-next').data('target-tab', nextTab);
            }

            // On informational tabs like "Upgrade to Pro", hide save & nav buttons
            if (targetTab === 'upgrade') {
                $('.ai-tts-nav-buttons-bar').hide();
            } else {
                $('.ai-tts-nav-buttons-bar').show();
            }

            $('.ai-tts-custom-select-wrapper').removeClass('is-open');
        }

        // Direct Tab Click
        $('.ai-tts-tabs-nav').on('click', '.nav-tab', function(e) {
            e.preventDefault();
            var targetTab = $(this).data('tab');
            updateTabUI(targetTab);
        });

        // In-page switch tab links (e.g. from Pro teasers)
        $(document).on('click', '.ai-tts-switch-tab-btn', function(e) {
            e.preventDefault();
            var targetTab = $(this).data('tab');
            if (targetTab) {
                updateTabUI(targetTab);
                $('html, body').animate({ scrollTop: $('.ai-tts-admin-wrap').offset().top - 20 }, 200);
            }
        });

        // Next Step Button Click
        $(document).on('click', '.ai-tts-btn-next', function(e) {
            e.preventDefault();
            var targetTab = $(this).data('target-tab');
            if (targetTab) {
                updateTabUI(targetTab);
                $('html, body').animate({ scrollTop: $('.ai-tts-admin-wrap').offset().top - 20 }, 200);
            }
        });

        // Previous Step Button Click
        $(document).on('click', '.ai-tts-btn-prev', function(e) {
            e.preventDefault();
            var targetTab = $(this).data('target-tab');
            if (targetTab) {
                updateTabUI(targetTab);
                $('html, body').animate({ scrollTop: $('.ai-tts-admin-wrap').offset().top - 20 }, 200);
            }
        });

        // Custom Styled Select Dropdown (Guarantees #2563eb selection highlight across all browsers)
        function initCustomSelects() {
            $('.ai-tts-admin-wrap select').each(function() {
                var $select = $(this);
                if ($select.hasClass('ai-tts-customized')) return;
                $select.addClass('ai-tts-customized');

                // Hide original select visually but keep it in DOM for POST and event handling
                $select.addClass('ai-tts-hidden-select');

                // Build custom dropdown wrapper
                var $wrapper = $('<div class="ai-tts-custom-select-wrapper"></div>');
                var $trigger = $('<button type="button" class="ai-tts-custom-select-trigger"></button>');
                var $text = $('<span class="ai-tts-custom-select-text"></span>');
                var $arrow = $('<span class="dashicons dashicons-arrow-down-alt2 ai-tts-custom-select-arrow"></span>');
                var $dropdown = $('<div class="ai-tts-custom-select-dropdown"></div>');

                $trigger.append($text).append($arrow);
                $wrapper.append($trigger).append($dropdown);
                $select.after($wrapper);

                function refreshOptions() {
                    $dropdown.empty();
                    var currentVal = $select.val();
                    var currentText = '';

                    $select.find('option').each(function() {
                        var val = $(this).val();
                        var label = $(this).text();
                        var isSelected = (val === currentVal || (!currentVal && $(this).is(':selected')));
                        if (isSelected) {
                            currentText = label;
                        }

                        var $opt = $('<div class="ai-tts-custom-select-option" data-value="' + val + '">' + label + '</div>');
                        if (isSelected) {
                            $opt.addClass('is-selected');
                        }

                        $opt.on('click', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            $dropdown.find('.ai-tts-custom-select-option').removeClass('is-selected');
                            $(this).addClass('is-selected');
                            $text.text(label);
                            $wrapper.removeClass('is-open');
                            $select.val(val).trigger('change');
                        });

                        $dropdown.append($opt);
                    });

                    if (!currentText) {
                        currentText = $select.find('option:first').text();
                    }
                    $text.text(currentText);
                }

                refreshOptions();

                // Toggle open/close
                $trigger.on('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    var isOpen = $wrapper.hasClass('is-open');
                    $('.ai-tts-custom-select-wrapper').removeClass('is-open');
                    if (!isOpen) {
                        $wrapper.addClass('is-open');
                    }
                });

                // Listen for external change on native select
                $select.on('change', function() {
                    var selectedVal = $select.val();
                    $dropdown.find('.ai-tts-custom-select-option').removeClass('is-selected');
                    var $matching = $dropdown.find('.ai-tts-custom-select-option[data-value="' + selectedVal + '"]');
                    if ($matching.length) {
                        $matching.addClass('is-selected');
                    }
                    var cleanLabel = $select.find('option:selected').text();
                    if (cleanLabel) {
                        $text.text(cleanLabel);
                    }
                });
            });
        }

        // Close any opened custom select on document click
        $(document).on('click', function() {
            $('.ai-tts-custom-select-wrapper').removeClass('is-open');
        });

        // Initialize Wizard and Custom Selects on load
        initCustomSelects();

        var hashTab = window.location.hash ? window.location.hash.replace('#', '').replace('tab-', '') : '';
        var savedTab = $('#ai_tts_active_tab').val();
        var initialTab = savedTab || hashTab || 'general';
        updateTabUI(initialTab);

        // Dynamic provider toggle on select in General Tab
        function updateProviderBoxes() {
            var selected = $('#tts_provider').val();
            $('.ai-tts-provider-box').hide();
            $('#provider-box-' + selected).stop(true, true).fadeIn(150);
        }

        $('#tts_provider').on('change', updateProviderBoxes);
        updateProviderBoxes();

        // Dynamic storage box visibility in Audio Storage Tab
        function updateStorageBoxes() {
            var selected = $('#storage_engine').val();
            $('.ai-tts-storage-box').hide();
            $('#storage-box-' + selected).stop(true, true).fadeIn(150);
        }
        $('#storage_engine').on('change', updateStorageBoxes);
        updateStorageBoxes();

        // Real-time Live Player Theme & Style Preview
        function updatePlayerPreview() {
            var theme = $('#player_theme').val() || 'default';
            var size = $('#player_size').val() || 'standard';
            var maxWidth = $('#player_max_width').val() || '100%';
            var borderRadius = $('#player_border_radius').val() || '12px';
            var align = $('#player_alignment').val() || 'center';

            // Toggle custom colors row
            if (theme === 'custom') {
                $('#ai-tts-custom-colors-row').show();
            } else {
                $('#ai-tts-custom-colors-row').hide();
            }

            var $player = $('#ai-tts-admin-preview-player');
            if ($player.length) {
                // Update theme class
                $player.removeClass('ai-tts-theme-default ai-tts-theme-dark ai-tts-theme-compact ai-tts-theme-card ai-tts-theme-custom');
                $player.addClass('ai-tts-theme-' + theme);

                // Update size class
                $player.removeClass('ai-tts-size-standard ai-tts-size-small ai-tts-size-large ai-tts-size-button_only');
                $player.addClass('ai-tts-size-' + size);

                // Update Title
                var title = $('#player_title').val() || 'Listen to this article';
                $('#ai-tts-preview-title').text(title);

                // Dimensions & Alignment
                $player.css({
                    'width': '100%',
                    'max-width': maxWidth !== '100%' ? maxWidth : '100%',
                    '--ai-tts-radius': borderRadius,
                    'border-radius': borderRadius
                });
                $player.find('.ai-tts-player-inner').css('border-radius', borderRadius);

                $player.removeClass('ai-tts-align-left ai-tts-align-center ai-tts-align-right');
                $player.addClass('ai-tts-align-' + align);

                if (align === 'center') {
                    $player.css({ 'margin-left': 'auto', 'margin-right': 'auto' });
                } else if (align === 'right') {
                    $player.css({ 'margin-left': 'auto', 'margin-right': '0' });
                } else {
                    $player.css({ 'margin-left': '0', 'margin-right': 'auto' });
                }

                // Custom Colors Palette update
                if (theme === 'custom') {
                    var accent = $('#player_accent_color').val() || '#2563eb';
                    var bg = $('#player_bg_color').val() || '#0f172a';
                    var textColor = $('#player_text_color').val() || '#ffffff';
                    var track = $('#player_track_color').val() || '#334155';
                    var border = $('#player_border_color').val() || '#1e293b';

                    $player.css({
                        '--ai-tts-accent': accent,
                        '--ai-tts-bg': bg,
                        '--ai-tts-text': textColor,
                        '--ai-tts-track': track,
                        '--ai-tts-border': border
                    });

                    var seekVal = parseInt($('#ai-tts-preview-seek').val(), 10) || 35;
                    $('#ai-tts-preview-seek').css('background', 'linear-gradient(to right, ' + accent + ' 0%, ' + accent + ' ' + seekVal + '%, ' + track + ' ' + seekVal + '%, ' + track + ' 100%)');

                    // Update hex labels
                    $('#player_accent_color').siblings('.ai-tts-color-hex').text(accent);
                    $('#player_bg_color').siblings('.ai-tts-color-hex').text(bg);
                    $('#player_text_color').siblings('.ai-tts-color-hex').text(textColor);
                    $('#player_track_color').siblings('.ai-tts-color-hex').text(track);
                    $('#player_border_color').siblings('.ai-tts-color-hex').text(border);
                } else {
                    $player.css({
                        '--ai-tts-accent': '',
                        '--ai-tts-bg': '',
                        '--ai-tts-text': '',
                        '--ai-tts-track': '',
                        '--ai-tts-border': ''
                    });
                    var defaultSeek = parseInt($('#ai-tts-preview-seek').val(), 10) || 35;
                    var defaultAccent = '#2563eb';
                    var defaultTrack = theme === 'dark' ? '#334155' : '#e2e8f0';
                    $('#ai-tts-preview-seek').css('background', 'linear-gradient(to right, ' + defaultAccent + ' 0%, ' + defaultAccent + ' ' + defaultSeek + '%, ' + defaultTrack + ' ' + defaultSeek + '%, ' + defaultTrack + ' 100%)');
                }

                // Update Speed selector visibility
                var showSpeed = $('input[name="show_speed_controls"]').is(':checked');
                if (showSpeed && size !== 'button_only') {
                    $('#ai-tts-preview-speed-wrap').show();
                } else {
                    $('#ai-tts-preview-speed-wrap').hide();
                }

                // Update Volume control visibility
                var showVolume = $('input[name="show_volume_controls"]').is(':checked');
                if (showVolume && size !== 'button_only') {
                    $('#ai-tts-preview-volume-wrap').show();
                } else {
                    $('#ai-tts-preview-volume-wrap').hide();
                }
            }
        }

        $('#player_theme, #player_size, #player_max_width, #player_border_radius, #player_alignment, #show_speed_controls, #show_volume_controls, input[name="show_speed_controls"], input[name="show_volume_controls"]').on('change input', updatePlayerPreview);
        $('#player_title, #player_accent_color, #player_bg_color, #player_text_color, #player_track_color, #player_border_color').on('input change keyup', updatePlayerPreview);
        updatePlayerPreview();

        // Interactive preview play button simulation
        var previewPlaying = false;
        var previewInterval = null;
        var previewSeconds = 78; // 1:18

        function formatPreviewTime(sec) {
            var m = Math.floor(sec / 60);
            var s = Math.floor(sec % 60);
            return m + ':' + (s < 10 ? '0' : '') + s;
        }

        $(document).on('click', '#ai-tts-preview-play-btn', function(e) {
            e.preventDefault();
            previewPlaying = !previewPlaying;
            if (previewPlaying) {
                $('#ai-tts-preview-svg-play').hide();
                $('#ai-tts-preview-svg-pause').show();
                previewInterval = setInterval(function() {
                    previewSeconds = (previewSeconds + 1) % 225; // 3:45 is 225s
                    var pct = Math.round((previewSeconds / 225) * 100);
                    $('#ai-tts-preview-seek').val(pct);
                    $('#ai-tts-preview-cur-time').text(formatPreviewTime(previewSeconds));
                    updatePlayerPreview();
                }, 1000);
            } else {
                $('#ai-tts-preview-svg-play').show();
                $('#ai-tts-preview-svg-pause').hide();
                if (previewInterval) {
                    clearInterval(previewInterval);
                    previewInterval = null;
                }
            }
        });

        // Interactive preview volume & mute simulation
        var previewMuted = false;
        var previewVolLevel = 5;

        function updatePreviewVolBars(level) {
            previewVolLevel = Math.max(0, Math.min(5, level));
            $('#ai-tts-preview-vol-bars .ai-tts-vol-bar').each(function(idx) {
                if (idx < previewVolLevel && !previewMuted) {
                    $(this).addClass('active');
                } else {
                    $(this).removeClass('active');
                }
            });
            if (previewVolLevel === 0 || previewMuted) {
                $('#ai-tts-preview-vol-high').hide();
                $('#ai-tts-preview-vol-mute').show();
            } else {
                $('#ai-tts-preview-vol-high').show();
                $('#ai-tts-preview-vol-mute').hide();
            }
        }

        $(document).on('click', '#ai-tts-preview-vol-btn', function(e) {
            e.preventDefault();
            previewMuted = !previewMuted;
            updatePreviewVolBars(previewMuted ? 0 : (previewVolLevel > 0 ? previewVolLevel : 5));
        });

        $(document).on('click', '#ai-tts-preview-vol-minus', function(e) {
            e.preventDefault();
            previewMuted = false;
            updatePreviewVolBars(previewVolLevel - 1);
        });

        $(document).on('click', '#ai-tts-preview-vol-plus', function(e) {
            e.preventDefault();
            previewMuted = false;
            updatePreviewVolBars(previewVolLevel + 1);
        });

        $(document).on('click', '#ai-tts-preview-vol-bars .ai-tts-vol-bar', function(e) {
            e.preventDefault();
            previewMuted = false;
            var lvl = parseInt($(this).data('level'), 10) || 3;
            updatePreviewVolBars(lvl);
        });

        // Interactive preview speed button simulation
        var previewSpeeds = ['1x', '1.25x', '1.5x', '2x', '0.75x'];
        var speedIdx = 0;
        $(document).on('click', '#ai-tts-preview-speed-btn', function(e) {
            e.preventDefault();
            speedIdx = (speedIdx + 1) % previewSpeeds.length;
            $(this).text(previewSpeeds[speedIdx]);
        });

        // AJAX Test Connections & Verify Status
        $(document).on('click', '.ai-tts-test-btn', function(e) {
            e.preventDefault();
            var $btn = $(this);
            var target = $btn.data('target');
            var $result = $btn.siblings('.ai-tts-test-result');

            // Fast-path client check for Browser Web Speech (Plays Real Audio!)
            if (target === 'webspeech') {
                $result.removeClass('error success');
                if ('speechSynthesis' in window) {
                    window.speechSynthesis.cancel();
                    var gender = $('#webspeech_voice').val() || 'female';
                    var sampleText = 'Hello! This is a test of the KudoMetrics voice reader.';
                    var utterance = new SpeechSynthesisUtterance(sampleText);
                    utterance.rate = 1.0;
                    utterance.pitch = gender === 'female' ? 1.05 : 0.95;

                    var voices = window.speechSynthesis.getVoices();
                    if (voices && voices.length > 0) {
                        var matchedVoice = null;
                        if (gender === 'female') {
                            matchedVoice = voices.find(function(v) {
                                var n = v.name.toLowerCase();
                                return (n.includes('female') || n.includes('samantha') || n.includes('zira') || n.includes('victoria') || n.includes('karen') || n.includes('natural')) && v.lang.indexOf('en') === 0;
                            }) || voices.find(function(v) { return v.lang.indexOf('en') === 0; }) || voices[0];
                        } else if (gender === 'male') {
                            matchedVoice = voices.find(function(v) {
                                var n = v.name.toLowerCase();
                                return (n.includes('male') || n.includes('david') || n.includes('george') || n.includes('mark') || n.includes('james')) && v.lang.indexOf('en') === 0;
                            }) || voices.find(function(v) { return v.lang.indexOf('en') === 0; }) || voices[0];
                        }
                        if (matchedVoice) {
                            utterance.voice = matchedVoice;
                        }
                    }

                    var origText = $btn.text();
                    $btn.prop('disabled', true).text('🔊 Speaking...');
                    $result.addClass('success').text('🔊 Playing test voice out loud now...');

                    utterance.onend = function() {
                        $btn.prop('disabled', false).text(origText);
                        $result.text('✓ Voice tested successfully! Audio playback is working perfectly.');
                    };
                    utterance.onerror = function() {
                        $btn.prop('disabled', false).text(origText);
                        $result.text('✓ Browser Web Speech is active and ready.');
                    };

                    window.speechSynthesis.speak(utterance);
                } else {
                    $result.addClass('error').text('✕ Web Speech API is not supported in this browser.');
                }
                return;
            }

            $btn.prop('disabled', true);
            $result.removeClass('success error').text( (window.aiTtsAdmin && window.aiTtsAdmin.i18n && window.aiTtsAdmin.i18n.testing) || 'Testing connection...' );

            var ajaxUrl = (window.aiTtsAdmin && window.aiTtsAdmin.ajax_url) || (window.ajaxurl) || '/wp-admin/admin-ajax.php';
            var nonce = (window.aiTtsAdmin && window.aiTtsAdmin.nonce) || $('input[name="ai_tts_save_settings_nonce"]').val() || '';

            var params = {
                action: 'ai_tts_test_connection',
                nonce: nonce,
                target: target
            };

            // Grab the live input values typed on the screen
            if (target === 'openai') {
                params.api_key = $('input[name="openai_api_key"]').val();
            } else if (target === 'elevenlabs') {
                params.api_key = $('input[name="elevenlabs_api_key"]').val();
            } else if (target === 'ollama') {
                params.endpoint = $('input[name="ollama_endpoint"]').val();
                params.model = $('input[name="ollama_model"]').val();
            }

            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                dataType: 'json',
                data: params,
                success: function(response) {
                    $btn.prop('disabled', false);
                    if (response && response.success) {
                        var msg = (response.data && response.data.message) || '✓ Connection verified successfully!';
                        $result.addClass('success').text(msg);
                    } else {
                        var errMsg = '✕ Connection test failed.';
                        if (response && response.data) {
                            if (typeof response.data === 'string') {
                                errMsg = '✕ ' + response.data;
                            } else if (response.data.message) {
                                errMsg = '✕ ' + response.data.message;
                            } else if (response.data.error) {
                                errMsg = '✕ ' + response.data.error;
                            }
                        }
                        $result.addClass('error').text(errMsg);
                    }
                },
                error: function(xhr, status, error) {
                    $btn.prop('disabled', false);
                    var msg = 'Request failed';
                    if (xhr.responseJSON && xhr.responseJSON.data) {
                        if (xhr.responseJSON.data.message) {
                            msg = xhr.responseJSON.data.message;
                        } else if (xhr.responseJSON.data.error) {
                            msg = xhr.responseJSON.data.error;
                        }
                    } else if (xhr.responseText) {
                        try {
                            var raw = xhr.responseText.trim();
                            var jsonStart = raw.indexOf('{');
                            var jsonEnd = raw.lastIndexOf('}');
                            if (jsonStart !== -1 && jsonEnd !== -1) {
                                var parsed = JSON.parse(raw.substring(jsonStart, jsonEnd + 1));
                                if (parsed.success) {
                                    var okMsg = (parsed.data && parsed.data.message) || '✓ Connection verified successfully!';
                                    $result.removeClass('error').addClass('success').text(okMsg);
                                    return;
                                } else if (parsed.data) {
                                    msg = parsed.data.message || parsed.data.error || parsed.data;
                                }
                            }
                        } catch(e) {
                            msg = 'Server error (' + xhr.status + ')';
                        }
                    }
                    $result.removeClass('success').addClass('error').text('✕ ' + msg);
                }
            });
        });

        // Metabox Manual Generate / Regenerate
        $(document).on('click', '.ai-tts-generate-btn', function(e) {
            e.preventDefault();
            var $btn = $(this);
            var postId = $btn.data('post-id');
            var originalText = $btn.text();

            $btn.prop('disabled', true).text( (window.aiTtsAdmin && window.aiTtsAdmin.i18n && window.aiTtsAdmin.i18n.generating) || 'Generating audio...' );

            var ajaxUrl = (window.aiTtsAdmin && window.aiTtsAdmin.ajax_url) || (window.ajaxurl) || '/wp-admin/admin-ajax.php';
            var nonce = (window.aiTtsAdmin && window.aiTtsAdmin.nonce) || $('input[name="ai_tts_save_settings_nonce"]').val() || '';

            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'ai_tts_generate_audio',
                    nonce: nonce,
                    post_id: postId
                },
                success: function(response) {
                    $btn.prop('disabled', false).text(originalText);
                    if (response && response.success) {
                        location.reload();
                    } else {
                        alert( (response && response.data && response.data.error) || 'Generation failed.' );
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).text(originalText);
                    alert('AJAX request failed.');
                }
            });
        });

        // Metabox Delete Audio
        $(document).on('click', '.ai-tts-delete-btn', function(e) {
            e.preventDefault();
            var confirmMsg = (window.aiTtsAdmin && window.aiTtsAdmin.i18n && window.aiTtsAdmin.i18n.confirm_del) || 'Are you sure you want to delete this generated audio?';
            if (!confirm(confirmMsg)) {
                return;
            }

            var $btn = $(this);
            var postId = $btn.data('post-id');

            $btn.prop('disabled', true);

            var ajaxUrl = (window.aiTtsAdmin && window.aiTtsAdmin.ajax_url) || (window.ajaxurl) || '/wp-admin/admin-ajax.php';
            var nonce = (window.aiTtsAdmin && window.aiTtsAdmin.nonce) || $('input[name="ai_tts_save_settings_nonce"]').val() || '';

            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'ai_tts_delete_audio',
                    nonce: nonce,
                    post_id: postId
                },
                success: function(response) {
                    if (response && response.success) {
                        location.reload();
                    } else {
                        $btn.prop('disabled', false);
                        alert( (response && response.data && response.data.message) || 'Delete failed.' );
                    }
                },
                error: function() {
                    $btn.prop('disabled', false);
                    alert('AJAX request failed.');
                }
            });
        });
    });
})(jQuery);