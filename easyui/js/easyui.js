// Extended
var xInputPlugin = [
    'validatebox','textbox','passwordbox','filebox','searchbox',
    'combo','combobox','combogrid','combotree',
    'datebox','datetimebox','numberbox',
    'spinner','numberspinner','timespinner','datetimespinner'
];
$.map(xInputPlugin, function(plugin){
    if ($.fn[plugin]){
        $.fn[plugin].defaults.missingMessage = 'Bagian ini diperlukan.';
    }
});
if ($.fn.validatebox){
    $.fn.validatebox.defaults.rules.email.message = 'Silakan isi alamat email.';
    $.fn.validatebox.defaults.rules.url.message = 'Harap masukkan URL yang valid.';
    $.fn.validatebox.defaults.rules.length.message = 'Harap masukkan nilai antara {0} dan {1}.';
    $.fn.validatebox.defaults.rules.remote.message = 'Silakan perbaiki bidang ini.';
}
$.extend($.fn.layout.methods, {
    close: function(jq, region){
        return jq.each(function(){
            var c = $(this);
            closePanel(region);
            closePanel('expand'+region.substr(0,1).toUpperCase()+region.substr(1));
            c.layout('resize');

            function closePanel(region){
                var p = c.layout('panel', region);
                if (p){
                    p.panel('close');
                }
            }
        })
    },
    open: function(jq, region){
        return jq.each(function(){
            var c = $(this);
            var p = $(this).layout('panel', region);
            var p1 = $(this).layout('panel', 'expand'+region.substr(0,1).toUpperCase()+region.substr(1));
            if (p.panel('options').collapsed){
                p1.panel('open');
            } else {
                p.panel('open');
            }
            $(this).layout('resize');
        })
    }
});
$.extend($.fn.panel.methods, {
    setIcon: function(jq, iconCls){
        return jq.each(function(){
            var opts = $(this).panel('options');
            var header = $(this).panel('header');
            var icon = header.find('.panel-icon');
            var title = header.find('.panel-title');
            if (iconCls){
                if (!icon.length){
                    icon = $('<div class="panel-icon"></div>').appendTo(header);
                }
                icon.removeClass(opts.iconCls).addClass(iconCls);
                title.addClass('panel-with-icon');
            } else {
                title.removeClass('panel-with-icon');
                icon.remove();
            }
            opts.iconCls = iconCls;
        });
    }
});
$.extend($.fn.datagrid.defaults.editors, {
    text: {
        init: function(container, options){
            var input = $('<input type="text" class="datagrid-editable-input">').appendTo(container);
            return input;
        },
        destroy: function(target){
            $(target).remove();
        },
        getValue: function(target){
            return $(target).val();
        },
        setValue: function(target, value){
            $(target).val(value);
        },
        resize: function(target, width){
            $(target)._outerWidth(width);
        }
    }
});
$.extend($.fn.validatebox.defaults.rules, {
    hp:{
        validator:function(value, param){
            var value = value.replace(/[^0-9]/g, '');
            return value.length >= param[0];
        },
        message: 'Minimal {0} digit angka.'
    },
    minLength: {
        validator: function(value, param){
            return value.length >= param[0];
        },
        message: 'Harap masukkan setidaknya {0} karakter.'
    },
    maxLen:{
        validator:function(value, param){
            var value = value.replace(/[^0-9]/g, '');
            return value.length <= param[0];
        },
        message: 'Maksimal {0} digit angka.'
    },
    minLen:{
        validator:function(value, param){
            var value = value.replace(/[^0-9]/g, '');
            return value.length >= param[0];
        },
        message: 'Minimal {0} digit angka.'
    },
    opt:{
        validator:function(value, param){
            var value = $(param[0]).combobox('getValue').replace(/[^0-9]/g, '');
            return value.length > 0;
        },
        message: 'Pilihan tidak ditemukan.'
    },
    combo:{
        validator:function(value, param){
            var data = $(param[0]).combobox('getData');
            for(var i=0; i<data.length; i++){
                if(value == data[i].text){
                    return true;
                    break;
                }
            }
            return false;
        },
        message: 'Pilihan tidak ditemukan.'
    },
    tgl:{
        validator:function(value, param){
            var t = value.split('-');
            if(param[0] == 'ID'){
                var d = t[0];
                var m = t[1];
                var y = t[2];
                if(d == undefined || m == undefined || y == undefined){
                    return false;
                }
                return Number(d) <= 31 && Number(m) <= 12 && y.length == 4;
            }else{
                return false;
            }
            return value.length > 0;
        },
        message: 'Format tanggal tidak sesuai.'
    },
    uniq:{
        validator:function(value,param){
            var ok = true;for(var i=0; i<param.length; i++){if (value == param[i]){ok = false; break;}}
            if (ok){return value;}
        },
        message: 'Kode sudah ada, gunakan kode yang lain.'
    },

});
$.extend($.fn.form.methods, {
    disable: function(jq){
        return jq.each(function(){
            var t = $(this);
            t.find('input')._propAttr('disabled','disabled');
            var plugins = ['combo','combobox','combotree','combogrid','datebox','datetimebox','spinner','timespinner','numberbox','numberspinner','slider'];
            for(var i=0; i<plugins.length; i++){
                var plugin = plugins[i];
                var r = t.find('.'+plugin+'-f');
                if (r.length && r[plugin]){
                    r[plugin]('disable');
                }
            }
            t.form('validate');
        })
    }, 
    readonly: function(jq){
        return jq.each(function(){
            var t = $(this);
            t.find('input')._propAttr('readonly','readonly');
            var plugins = ['combo','combobox','combotree','combogrid','datebox','datetimebox','spinner','timespinner','numberbox','numberspinner','slider'];
            for(var i=0; i<plugins.length; i++){
                var plugin = plugins[i];
                var r = t.find('.'+plugin+'-f');
                if (r.length && r[plugin]){
                    r[plugin]('readonly');
                }
            }
            t.form('validate');
        })
    }, 
});

// Message
function xMsg(title, msg, height = 200){
    $.messager.show({
        title:title, msg:msg, showType:'slide', style:{
            right:'',
            top:document.body.scrollTop+document.documentElement.scrollTop,
            bottom:'', 
            height:height, 
        }
    });
}
function xMsgErr(msg){$.messager.alert('Kesalahan', msg, 'error');}
function xMsgInfo(msg){$.messager.alert('Informasi', msg, 'info');}
function xMsgQuestion(msg){$.messager.alert('Pertanyaan', msg, 'question');}
function xMsgWarning(msg){$.messager.alert('Peringatan', msg, 'warning');}
function xMsgShow(title, msg, type='show'){$.messager.show({title: title, msg: msg, timeout: 5000, showType: 'show'});}
function xMsgSlide(title, msg, type='slide'){$.messager.show({title: title, msg: msg, timeout: 5000, showType: 'slide'});}
function xMsgFide(title, msg, type='fade'){$.messager.show({title: title, msg: msg, timeout: 0, showType: 'fade'});}
function xMsgAlert(title, msg){$.messager.alert({title: title, msg: msg});}
function xMsgProgress(title, msg){$.messager.progress({title: title, msg: msg});}

//Input
function xInputType(target){
    var plugins = $.parser.plugins;
    for(var i=plugins.length-1; i>=0; i--){
        if ($(target).data(plugins[i])){
            return plugins[i];
        }
    }
    return false;
}
function xInputBindIconsClear(){
    $.map(xInputPlugin, function(plugin){
        if ($.fn[plugin]){
            $.fn[plugin].defaults.icons = [{
                iconCls:'icon-clear', 
                handler:function(e){
                    var target = $(e.data.target);
                    target[plugin]('clear');
                    target[plugin]('textbox').focus();
                }
            }];
        }
    });
}
function xInputRemoveIconsClear(e){
    var plugin = xInputType(e);
    $(e)[plugin]({
        icons:[], 
    });
}
function xInputReadonly(ids){
    $.each(ids, function(i, id){
        var target = $('#'+id);
        var plugin = xInputType(target);
        var value = target[plugin]('getValue');
        target[plugin]({readonly:true,required:false,icons:[],value:value});
    });
}