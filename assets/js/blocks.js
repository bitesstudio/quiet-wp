(function (wp) {
  'use strict';
  if (!wp || !wp.blocks || !wp.element) { return; }

  var el = wp.element.createElement;
  var __ = wp.i18n.__;
  var registerBlockType = wp.blocks.registerBlockType;
  var RichText = wp.blockEditor.RichText;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var SelectControl = wp.components.SelectControl;

  var ICONS = {
    success: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8.5 12.2l2.4 2.4 4.6-5"/></svg>',
    warning: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.3 3.9L1.9 18a2 2 0 0 0 1.7 3h16.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></svg>',
    error: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9 9l6 6M15 9l-6 6"/></svg>',
    info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>'
  };

  var LABELS = {
    success: __('成功', 'quiet'),
    warning: __('警告', 'quiet'),
    error: __('错误', 'quiet'),
    info: __('提醒', 'quiet')
  };

  function icon(level) {
    return el('span', {
      className: 'quiet-notice-icon',
      dangerouslySetInnerHTML: { __html: ICONS[level] || ICONS.info }
    });
  }

  registerBlockType('quiet/notice', {
    title: __('提示框', 'quiet'),
    description: __('带状态图标和标题的内容提示：成功 / 警告 / 错误 / 提醒。', 'quiet'),
    category: 'design',
    icon: 'info-outline',
    keywords: ['notice', 'alert', __('提示', 'quiet'), __('警告', 'quiet')],
    supports: { html: false, align: ['wide'] },
    attributes: {
      level: { type: 'string', default: 'success' },
      title: { type: 'string', default: '' },
      content: { type: 'string', default: '' }
    },
    example: {
      attributes: { level: 'success', title: __('成功', 'quiet'), content: __('这里写提示内容。', 'quiet') }
    },
    edit: function (props) {
      var a = props.attributes;
      var set = props.setAttributes;
      var blockProps = useBlockProps({ className: 'quiet-notice quiet-notice--' + a.level });
      return el(
        'div',
        blockProps,
        el(
          InspectorControls,
          {},
          el(
            PanelBody,
            { title: __('提示设置', 'quiet') },
            el(SelectControl, {
              label: __('等级', 'quiet'),
              value: a.level,
              options: [
                { label: __('成功（绿色对号）', 'quiet'), value: 'success' },
                { label: __('警告（黄色）', 'quiet'), value: 'warning' },
                { label: __('错误（红色）', 'quiet'), value: 'error' },
                { label: __('提醒（灰色）', 'quiet'), value: 'info' }
              ],
              onChange: function (v) { set({ level: v }); }
            })
          )
        ),
        el(
          'div',
          { className: 'quiet-notice-head' },
          icon(a.level),
          el(RichText, {
            tagName: 'span',
            className: 'quiet-notice-title',
            value: a.title,
            placeholder: LABELS[a.level] || LABELS.info,
            onChange: function (v) { set({ title: v }); }
          })
        ),
        el(RichText, {
          tagName: 'div',
          className: 'quiet-notice-body',
          value: a.content,
          placeholder: __('这里写提示内容。', 'quiet'),
          onChange: function (v) { set({ content: v }); }
        })
      );
    },
    save: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps.save({ className: 'quiet-notice quiet-notice--' + a.level });
      var title = a.title ? a.title : (LABELS[a.level] || LABELS.info);
      return el(
        'div',
        blockProps,
        el(
          'div',
          { className: 'quiet-notice-head' },
          icon(a.level),
          el(RichText.Content, { tagName: 'span', className: 'quiet-notice-title', value: title })
        ),
        el(RichText.Content, { tagName: 'div', className: 'quiet-notice-body', value: a.content })
      );
    }
  });
})(window.wp);
