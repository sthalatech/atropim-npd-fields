Espo.define('npd-fields:views/product/fields/npd-stage', 'views/fields/colored-enum', function (Dep) {
    return Dep.extend({
        listTemplate: 'npd-fields:product/fields/npd-stage/detail',
        detailTemplate: 'npd-fields:product/fields/npd-stage/detail'
    });
});
