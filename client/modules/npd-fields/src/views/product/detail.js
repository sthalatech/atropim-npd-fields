Espo.define('npd-fields:views/product/detail', 'pim:views/product/detail', function (Dep) {
    return Dep.extend({
        getBreadcrumbsItems: function () {
            const items = Dep.prototype.getBreadcrumbsItems.call(this);
            const data = this.model.get('data') || {};
            const stage = data.field?.npdStage || this.model.get('npdStage');
            if (!stage) {
                return items;
            }

            const label = items[items.length - 1];
            if (!label) {
                return items;
            }

            const escapeHtml = function (value) {
                return String(value == null ? '' : value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            };
            const text = label.html ? String(label.html) : escapeHtml(label.label);
            const options = this.getMetadata().get(['entityDefs', 'Product', 'fields', 'npdStage', 'options']) || [];
            const colors = this.getMetadata().get(['entityDefs', 'Product', 'fields', 'npdStage', 'optionColors']) || [];
            const color = colors[options.indexOf(stage)] || '6c757d';
            const stageLabel = this.getLanguage().translateOption(stage, 'npdStage', 'Product') || stage;
            const safeLabel = escapeHtml(stageLabel);
            const safeColor = /^[0-9a-fA-F]{6}$/.test(String(color)) ? color : '6c757d';

            label.html = text + '<span class="label npd-header-stage" style="background-color:#' + safeColor + ';color:#fff;padding:2px 8px;border-radius:10px;font-size:12px;margin-inline-start:8px;white-space:nowrap;">' + safeLabel + '</span>';
            return items;
        }
    });
});
