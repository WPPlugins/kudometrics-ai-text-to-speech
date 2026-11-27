/**
 * Gutenberg & Editor Panel Integration for AI TTS Player
 */
(function() {
    'use strict';

    if (window.wp && wp.plugins && wp.editPost && wp.element && wp.components) {
        var el = wp.element.createElement;
        var PluginDocumentSettingPanel = wp.editPost.PluginDocumentSettingPanel;
        var Button = wp.components.Button;
        var Spinner = wp.components.Spinner;
        var useSelect = wp.data.useSelect;
        var useState = wp.element.useState;

        var AiTtsGutenbergPanel = function() {
            var postId = useSelect(function(select) {
                return select('core/editor').getCurrentPostId();
            }, []);

            var [loading, setLoading] = useState(false);
            var [status, setStatus] = useState('');

            var handleGenerate = function() {
                if (!postId) return;
                setLoading(true);

                jQuery.post(aiTtsAdmin.ajax_url, {
                    action: 'ai_tts_generate_audio',
                    nonce: aiTtsAdmin.nonce,
                    post_id: postId
                }, function(response) {
                    setLoading(false);
                    if (response.success) {
                        setStatus('Ready');
                        alert(response.data.message || 'Audio generated successfully!');
                    } else {
                        alert(response.data.error || 'Audio generation failed.');
                    }
                }).fail(function() {
                    setLoading(false);
                    alert('Network error.');
                });
            };

            return el(
                PluginDocumentSettingPanel,
                {
                    name: 'ai-tts-panel',
                    title: 'AI Text to Speech Player',
                    icon: 'controls-volumeon',
                },
                el('p', {}, 'Manage audio narration and text-to-speech for this post.'),
                loading ? el(Spinner, {}) : null,
                el(
                    Button,
                    {
                        isPrimary: true,
                        onClick: handleGenerate,
                        disabled: loading,
                        style: { marginTop: '10px' }
                    },
                    'Generate / Update Speech'
                )
            );
        };

        wp.plugins.registerPlugin('ai-tts-player-gutenberg', {
            render: AiTtsGutenbergPanel,
            icon: 'controls-volumeon'
        });
    }
})();