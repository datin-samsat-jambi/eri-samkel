// Common
function xIsEmpty(x){
    return typeof x == 'string' && !x.trim() || typeof x == 'undefined' || x === null;
}
function xIframe(src, id=''){
    return `
        <iframe id="${id}" src="${src}" style="display:block; top:0; left:0; bottom:0; right:0; width:100%; height:100%; border:none; margin:0; padding:0; overflow:hidden; z-index:999999;">
            Your browser doesn't support iframes
        </iframe>
    `;
}
function xDateFormatter(date, j = '-'){
    var y = date.getFullYear();
    var m = date.getMonth()+1;
    var d = date.getDate();
    return (d<10?('0'+d):d)+j+(m<10?('0'+m):m)+j+y;
}
function xDateParser(s, j = '-'){
    if (!s) return new Date();
    var ss = (s.split(j));
    var y = parseInt(ss[0],10);
    var m = parseInt(ss[1],10);
    var d = parseInt(ss[2],10);
    if (!isNaN(y) && !isNaN(m) && !isNaN(d)){
        return new Date(d,m-1,y);
    } else {
        return new Date();
    }
}
function xDateID(s, j = '-'){
    if(xIsEmpty(s)){
        return '';
    }
    var date = new Date(s);
    var y = date.getFullYear();
    var m = date.getMonth()+1;
    var d = date.getDate();
    return [(d < 10 ? '0' + d : d), (m < 10 ? '0' + m : m), y].join(j);
}
function xFormData(tagId){
    var data = {};
    var fm = $(tagId).serializeArray();
    for(var x = 0; x < fm.length; x++){
        var item = fm[x];
        data[item['name']] = item['value'];
    }
    return data;
}
function xGetStringLength(s,  l = 30){
    if(s.length <= l){
        return s;
    }else{
        return s.substring(0, l) + '...';
    }
}

// Handler
function xError(e){
    var x = $('body');
    //console.log(x.find('.x-error').length);
    if(x.find('.x-error').length == 0){
        x.append('<div class="x-error" style="padding:5px;"></div>');
        $('.x-error').dialog({
            modal:true,closed:true,cache:false,resizable:true,cls:xColor,
            title:'Page Error',iconCls:'fa fa-code',width:'90%',height:500, 
            buttons:[{
                text:'Tutup',
                handler:function(){$('.x-error').dialog('close')}
            }]
        });
    }
    var content = e;
    var post = '';
    if(typeof e == 'object'){
        content = e.responseText;
        post = JSON.stringify(e.post, null, 2);
    }
    $('.x-error').dialog({
        content:`
            <b>POST:</b><br>
            ${post}<br><br>
            <b>RESULT:</b><br>
            ${content}
        `, 
    }).dialog('open').dialog('center');
}
function xDialog(opt, tag = ''){
    var t = $('body');
    var x = 'x-dialog'+tag;
    //console.log(t.find('.'+x).length);
    if(t.find('.'+x).length == 0){
        t.append(`<div class="${x}" style="padding:1px;"></div>`);
        $('.'+x).dialog({
            modal:true,closed:true,cache:false,resizable:true,maximizable:true,cls:xColor,
            title:'X Dialog',iconCls:'fa fa-code',width:'90%',height:'90%',
        });
    }
    $('.'+x).dialog(opt).dialog('open').dialog('center');
}
function xPanel(content){
    var t = $('body');
    var x = 'x-panel';
    //console.log(t.find('.'+x).length);
    if(t.find('.'+x).length == 0){
        t.append(`<div class="${x}"></div>`);
    }
    $('.'+x).panel({fit:true, content:content});
}
function xDownload(file_name, file_site){
    var $x = $('<a>');
    $x.attr('href', file_site);
    $('body').append($x);
    $x.attr('download', file_name);
    $x[0].click();
    $x.remove();
}
function xPDF(title, file_site){
    xDialog({title:title, iconCls:'fa fa-file-pdf-o', content:xIframe(file_site)});
}
function xPost(url, data, msg, _callBack){
    var post = {url:url, data:data, msg:msg};
    //console.log(post);
    $.ajax({
        url      : url,
        type     : 'POST',
        dataType : 'json', 
        data     : data,
        beforeSend: function(){
            if(!xIsEmpty(msg)){
                var dlg = $.messager.progress({
                    msg: `<img src="${xLoader}" style="height:50px"><br>${msg}`
                });
                $.messager.progress('bar').hide();
                dlg.dialog('resize');
            }
        }, 
        complete: function(){
            if(!xIsEmpty(msg)){
                $.messager.progress('close');
            }
        }, 
        success: function(r){
            console.log(r);
            if(r.status != undefined){
                if(r.status == true){
                    _callBack(r);
                }else{
                    $.messager.alert('Terjadi Kesalahan', r.message, 'warning');                           
                }
            }else{
                xError({status:'---', statusText:'Json Result', responseText:JSON.stringify(r, null, 2), post:post});
            }
        }, 
        error:function(e){
            e.post = post;
            xError(e)
        }
    });
}
function xTab(e, title, content, icon = '', closable = true){
    //console.log(title);
    if (e.tabs('exists', title)){
        return e.tabs('select', title);
    } 
    var tools = [];
    if(closable == true){
        tools = [{
            iconCls:'icon-mini-refresh',
            handler:function(){
                var slc = e.tabs('getSelected');
                e.tabs('update', {
                    tab: slc,
                    options: {
                        content: slc.panel('options')['content'], 
                    }
                });
            }
        }];
    }
    e.tabs('add',{
        title: title,
        content: content, 
        iconCls: icon, 
        closable: closable, 
        tools: tools
    });
    }
function xTabSelectFolder(tag, select = 0){
    $('#'+tag).tabs({
        onSelect: function(title, index){
            var _tab = $(this).tabs('getSelected');
            var _opt = _tab.panel('options');
            var _newOpt = {
                iconCls: 'fa fa-folder-open', 
            };
            if(_opt.content == null){
                _newOpt.content = xIframe(_opt.contentURL);
            }
            $(this).tabs('update', {
                tab:_tab, 
                options:_newOpt
            });
        }, 
        onUnselect: function(title, index){
            var _tab = $(this).tabs('getTab', index);
            $(this).tabs('update', {
                tab:_tab, 
                options:{
                    iconCls: 'fa fa-folder', 
                }
            });
        },
    }).tabs('select', select);
}
function xTabContentRight(title, link, pl = 1, pr = 1){
            var cUrl = xURL(link);
            return `<div title="${title}" iconCls="fa fa-chevron-circle-right" style="padding-left:${pl}px; padding-right:${pr}px;" data-options="contentURL:'${cUrl}'"></div>`;
        }
function xTabContentDown(title, link, pl = 1, pr = 1){
            var cUrl = xURL(link);
            return `<div title="${title}" iconCls="fa fa-chevron-circle-down" style="padding-left:${pl}px; padding-right:${pr}px;" data-options="contentURL:'${cUrl}'"></div>`;
        }
function xTabContentDownFolder(title, link, pl = 1, pr = 1){
            var cUrl = xURL(link);
            return `<div title="${title}" iconCls="fa fa-folder" style="padding-left:${pl}px; padding-right:${pr}px;" data-options="contentURL:'${cUrl}'"></div>`;
        }
function xTabContentUpFolder(title, link, pl = 1, pr = 1){
            var cUrl = xURL(link);
            return `<div title="${title}" iconCls="fa fa-folder" style="padding-left:${pl}px; padding-right:${pr}px;" data-options="contentURL:'${cUrl}'"></div>`;
        }

// Plugin
function xInputDatalist(target, opt){
    //console.log(opt)
    var t = $('#'+target);
    var x = '#x-datalist-'+target;
    //console.log(t.find(x).length);
    if(t.find(x).length == 0){
        t.append(`<div id="${x.replace('#', '')}" ></div>`);
        $(x).datalist({
            checkbox: true, lines: true, fit:true, border:false, singleSelect:false, data:[], onLoadError: xError, 
            valueField:'id', textField:'text', groupField:'grup', 
        });
    }
    switch(opt){
        case 'getList':
            return $(x).datalist('getChecked');
            break;
        default:
            $(x).datalist('load', opt.url);
            break;
    }
}
function xEasyUITextEditor(target, opt){
    if($('#'+target).find('#x-easyui-text-editor-'+target).length == 0){
        var width = '650px';
        if(opt.panel.width != undefined){
            width = opt.panel.width;
        }
        $('#'+target).append(`
            <div id="x-easyui-text-editor-${target}-layout">
                <div data-options="region:'west',split:false,border:false," style="width:${width}; padding:0px; ">
                    <div id="x-easyui-text-editor-${target}" style="padding:20px; "></div>
                </div>
                <div data-options="region:'center', border:false, "></div>
            </div>
        `);
        $('#x-easyui-text-editor-'+target+'-layout').layout({fit:true,});
        var toolbar = [
            'bold','italic','strikethrough','underline','-',
            'justifyleft','justifycenter','justifyright','justifyfull','-',
            'insertorderedlist','insertunorderedlist','outdent','indent','-',
            'insertimage','insertlink','-',
            'forecolor','backcolor','-',
            'formatblock','fontname','fontsize',
        ];
        var commands = $.fn.texteditor.defaults.commands;
        if(opt.onSave != undefined){
            toolbar.push('-');
            toolbar.push('save');
            commands = $.extend($.fn.texteditor.defaults.commands, {save:{type: 'linkbutton', text:'Simpan Perubahan', iconCls: 'icon-save', onClick: function(){
                opt.onSave();
            }}});
        }
        $('#x-easyui-text-editor-'+target).texteditor({fit:true, border:'thin', toolbar:toolbar, commands:commands});
        if(opt.text != undefined){
            $('#x-easyui-text-editor-'+target).texteditor('setValue', opt.text);
        }
    }
    if(opt == 'getText'){
        return $('#x-easyui-text-editor-'+target).texteditor('getValue');
    }
}
function xInputTextEditor(target, opt){
    var t = $('#'+target);
    var x = '#x-text-editor-'+target;
    //console.log(t.find(x).length);
    if(t.find(x).length == 0){
        _render();
    }
    function _render(){
        var te = x.replace('#', '');
        var xte = '#'+te;
        t.append(`
            <div id="${te}">
                <input id="${te}-input">
            </div>
        `);
        var input = $(xte+'-input');
        var options = {
            labelPosition:'left', labelWidth:100, label:'', labelAlign:'left', width:'100%', height: '100%', multiline:true, 
            required:false, readonly:false, prompt:'Tidak ada catatan!', value: opt.text, 
        }
        if(opt.options != undefined){
            $.extend(options, opt.options);
        }
        input.textbox(options).textbox('textbox').css('font-size', 16).css('padding', 5);
        if(opt.onSave != undefined){
            t.append(`
                <div id="${te}-act" style="padding:5px; text-align:right; ">
                    <a id="${te}-save" href="javascript:void(0)" class="${xColor}" iconCls="fa fa-check">Simpan</a>
                </div>
            `);
            $(xte+'-save').linkbutton({onClick:__onSave}).linkbutton('enable');
        }
        $(xte).panel({
            fit: true, border:false, footer:(opt.onSave != undefined ? xte+'-act' : ''), cls:'', title:' ', 
            tools:[{
                iconCls:'icon-font-down', 
                handler:function(){
                    var fs = input.textbox('textbox').css('font-size');
                    var dw = Number(fs.replace('px', '')) - 5;
                    input.textbox('textbox').css('font-size', 16).css('font-size', dw+'px');
                }
            },{
                iconCls:'icon-font-up', 
                handler:function(){
                    var fs = input.textbox('textbox').css('font-size');
                    var up = Number(fs.replace('px', '')) + 5;
                    input.textbox('textbox').css('font-size', 16).css('font-size', up+'px');
                }
            }], 
            onResize:function(w, h){
                input.textbox('resize');
            }
        });
        input.textbox('textbox').focus();
        function __getText(){
            return input.textbox('getValue');
        }
        function __onSave(){
            var text = __getText();
            //console.log(typeof opt.onSave);
            if(typeof opt.onSave == 'function'){
                opt.onSave(text);
            }
            if(typeof opt.onSave == 'object'){
                //x post

            }
        }   
    }
    switch(opt){
        case 'getText':
            return $(x+'-input').textbox('getText');
            break;
    }
}
function xUploadLampiran(target, opt){
    var data = [];
    var t = $('#'+target);
    var x = '#x-upload-lampiran-'+target;
    //console.log(t.find(x).length);
    if(t.find(x).length == 0){
        _render();
    }
    function _render(){
        var p = x.replace('#', '');
        var xp = '#'+p;
        t.append(`
            <div id="${p}"></div>
            <div id="${p}-tl" style="height: 40px; padding: 3px 2px;">
                <div style="float: left;">
                    <a id="${p}-add" href="javascript:void(0)" plain="true" iconCls="fa fa-plus">Tambah</a> 
                </div>
                <div class="datagrid-btn-separator"></div>
            </div>

            <div id="${p}-dlg" style="padding:1px;">
                <form id="${p}-form" method="post" enctype="multipart/form-data">
                    <div style="display:block; width:60%; float:left; ">
                        <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 3px; ">
                            <tr>
                                <td class="csm-form-title" style="width:100px; max-width:150px; ">Nomor</td>
                                <td class="csm-form-input"><input id="${p}-form-no"></td>
                            </tr>
                            <tr>
                                <td class="csm-form-title" style="width:100px; max-width:150px; ">File</td>
                                <td class="csm-form-input"><input id="${p}-form-file"></td>
                            </tr>
                            <tr>
                                <td class="csm-form-title">Keterangan</td>
                                <td class="csm-form-input"><input id="${p}-form-text"></td>
                            </tr>
                        </table>
                    </div>
                    <div style="display:block; width:40%; float:left; text-align:center; padding-top:3px;">
                        <img id="${p}-form-img" src="${xURL('uploads/apps/no-image.png')}" style="width:180px; height:180px; object-fit: contain; border:1px solid #ccc; ">
                    </div>
                </form> 
            </div>
            <div id="${p}-dlg-act">
                <a id="${p}-dlg-upload" href="javascript:void(0)" class="${xColor}">Uplaod</a> 
                <a id="${p}-dlg-cancel" href="javascript:void(0)">Batal</a>
            </div>

            <div id="${p}-dlg-edit" style="padding:1px;">
                <form id="${p}-form-edit" method="post" enctype="multipart/form-data">
                    <div style="display:block; width:60%; float:left; ">
                        <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 3px; ">
                            <tr>
                                <td class="csm-form-title" style="width:100px; max-width:150px; ">Nomor</td>
                                <td class="csm-form-input"><input id="${p}-form-edit-no"></td>
                            </tr>
                            <tr>
                                <td class="csm-form-title">Keterangan</td>
                                <td class="csm-form-input"><input id="${p}-form-edit-text"></td>
                            </tr>
                        </table>
                    </div>
                    <div style="display:block; width:40%; float:left; text-align:center; padding-top:3px;">
                        <img id="${p}-form-edit-img" src="${xURL('uploads/apps/no-image.png')}" style="width:180px; height:180px; object-fit: contain; border:1px solid #ccc; ">
                    </div>
                </form> 
            </div>
            <div id="${p}-dlg-edit-act">
                <a id="${p}-dlg-edit-save" href="javascript:void(0)" class="${xColor}">Simpan</a> 
                <a id="${p}-dlg-edit-cancel" href="javascript:void(0)">Batal</a>
            </div>

            <div id="${p}-data-info" style="display:none;"></div>
        `);
        $(xp).panel({fit:true, border:false, header:xp+'-tl', cls:''});
        $(xp+'-add').linkbutton({onClick:__onAdd});
        
        $(xp+'-form-no').numberspinner({min:0, width:80, prompt:'No', icons:[]});
        $(xp+'-form-file').filebox({
            required:true, readonly:false, accept:['.png','.jpg','.jpeg'], buttonText:'Cari', icons:[], width:'100%', 
            onChange: function (n, o){
                if(n != ''){
                    var files = $(this).filebox('files');
                    $(xp+'-form-img').attr('src', URL.createObjectURL(files[0]));
                }
            }
        });
        $(xp+'-form-text').textbox({multiline:true, height:90, width:'100%'});
        $(xp+'-dlg-upload').linkbutton({iconCls:'fa fa-upload', plain:false, onClick:__onUpload});
        $(xp+'-dlg-cancel').linkbutton({iconCls:'', plain:false, onClick:function(){$(xp+'-dlg').dialog('close');}});
        $(xp+'-dlg').dialog({
            title:'Lampiran', iconCls:'fa fa-file', width:600, height:270, 
            modal:true, closed:true, cache:false, resizable:true, maximizable:true, buttons:xp+'-dlg-act', 
        });

        $(xp+'-form-edit-no').numberspinner({min:0, width:80, prompt:'No', icons:[]});
        $(xp+'-form-edit-text').textbox({multiline:true, height:130, width:'100%'});
        $(xp+'-dlg-edit-save').linkbutton({iconCls:'fa fa-check', plain:false});
        $(xp+'-dlg-edit-cancel').linkbutton({iconCls:'', plain:false, onClick:function(){$(xp+'-dlg-edit').dialog('close');}});
        $(xp+'-dlg-edit').dialog({
            title:'Lampiran', iconCls:'fa fa-file', width:600, height:270, 
            modal:true, closed:true, cache:false, resizable:true, maximizable:true, buttons:xp+'-dlg-edit-act', 
        });

        if(opt.data != undefined){
            $.each(opt.data, function(i, img){
                __addImage(img);
            });
        }

        function __onAdd(){
            $(xp+'-dlg').dialog('open').dialog('doLayout').dialog('center');
            $(xp+'-form-no').numberspinner('setValue', $(xp).find('.'+p+'-img').length+1);
        }
        function __onUpload(){
            if(!$(xp+'-form').form('enableValidation').form('validate')){
                return false;
            }
            var path = opt.path != undefined ? opt.path : '_path';
            var post = opt.post != undefined ? opt.post : [];
            var url = opt.url != undefined ? opt.url : xURL('up/lampiran');
            var files = $(xp+'-form-file').filebox('files');
            var formData = new FormData();
            for(var i=0; i<files.length; i++){
                formData.append('_file', files[i], files[i].name);
            }
            formData.append('_path', path);
            $.each(post, function(k, v){
                formData.append(k, v);
            });
            $.ajax({
                url:url,
                type:'post',
                data:formData,
                contentType:false,
                processData:false,
                beforeSend: function(){
                    var dlg = $.messager.progress({msg: `<img src="${xLoader}" style="height:50px"><br>Upload file`});
                    $.messager.progress('bar').hide();
                    dlg.dialog('resize');
                }, 
                complete: function(){
                    $.messager.progress('close');
                }, 
                success:function(r){
                    console.log(r);
                    if(r.status == true){
                        var img = r.data;
                        img.file_no = $(xp+'-form-no').numberspinner('getValue');
                        img.file_ket = $(xp+'-form-text').textbox('getValue');
                        $(xp+'-form').form('clear');
                        $(xp+'-form-img').attr('src', xURL('uploads/apps/no-image.png'));
                        $(xp+'-dlg').dialog('close');
                        if(opt.onUpload != undefined){
                            if(typeof opt.onUpload == 'function'){
                                opt.onUpload(r.data);
                            }else{
                                var post = $.extend({_state:'upload_lampiran', _inputs:img, _id:null}, opt.onUpload.post);
                                xPost(opt.onUpload.url, post, 'Menyimpan lampiran...', function(rs){
                                    img.id = rs.data;
                                    __addImage(img);
                                    xMsgSlide(rs.message.title, rs.message.body, rs.message.type);
                                });
                            }
                        }else{
                            __addImage(img);
                        }
                    }else{
                        $.messager.alert(r.message.title, r.message.body, r.message.type);
                    }
                }, 
                error:xError
            });    
        }
        function __addImage(img){
            var i = $(xp).find('.'+p+'-img').length+1;
            data[i] = img;
            //console.log(typeof img.id);
            var info = img.id != undefined ? 'display:none;' : '';
            $(xp).append(`
                <div id="${p}-img-${i}" class="${p}-img" style="float:left; padding-top:3px; width:230px; height:230px; position: relative; border:1px solid #ccc; margin:5px;  ">
                    <img src="${xURL(img.file_url)}" style="width:100%; height:100%; object-fit: contain; cursor:pointer; ">
                    <div style="position: absolute; top: 5px; left: 5px; background:orange; padding:2px 5px;">
                        ${img.file_size}
                    </div>
                    <div style="position: absolute; top: 5px; right: 5px;"> 
                        <a id="${p}-img-search-${i}" href="javascript:;" class="textbox-icon icon-search"></a>
                        <a id="${p}-img-edit-${i}" href="javascript:;" class="textbox-icon icon-edit"></a>
                        <a id="${p}-img-remove-${i}" href="javascript:;" class="textbox-icon icon-clear"></a>
                    </div>
                    <div id="${p}-info-${i}" style="position: absolute; bottom: 55px; right: 5px; padding:2px 5px; background:orange; ${info}">
                        Baru
                    </div>
                    <div id="${p}-ket-${i}" style="position: absolute; bottom: 0px; left: 0px; background:#f5f5f5; padding:2px 5px; border-top:1px solid #ccc; height:50px; width:100%; ">
                        [${img.file_no}] ${(img.file_ket.length > 80 ? img.file_ket.substring(0,79)+'...' : img.file_ket)}
                    </div>
                    <form id="${p}-form-data-${i}" method="post" enctype="multipart/form-data">
                        <input id="${p}-form-data-id-${i}" type="hidden" name="id">
                        <input id="${p}-form-data-no-${i}" type="hidden" name="file_no">
                        <input type="hidden" name="file_name">
                        <input id="${p}-form-data-file-${i}" type="hidden" name="file_url">
                        <input type="hidden" name="file_size">
                        <input id="${p}-form-data-text-${i}" type="hidden" name="file_ket">
                    </form>
                </div>
            `);
            $(xp+'-form-data-'+i).form('load', img);
            $(xp+'-img-search-'+i).on('click', function(e){
                xDialog({
                    title:'File', iconCls:'fa fa-eye', content:`
                        <img src="${xURL(data[i].file_url)}" height="100%" width="100%" style="object-fit: contain;">
                    `
                });
            });
            $(xp+'-img-remove-'+i).on('click', function(e){
                //console.log(data[i]);
                if(opt.onDelete != undefined){
                    if(typeof opt.onDelete == 'function'){
                        opt.onDelete(data[i]);
                    }else{
                        $.messager.confirm('Konfirmasi', 'Hapus lampiran?', function(c){
                            if (c){
                                var post = $.extend({_state:'delete_lampiran', _id:data[i].id}, opt.onDelete.post);
                                xPost(opt.onDelete.url, post, 'Menghapus lampiran...', function(r){
                                    ___onRemove();
                                    xMsgSlide(r.message.title, r.message.body, r.message.type);
                                });
                            }
                        });
                    }
                }else{
                    ___onRemove();
                }

                function ___onRemove(){
                    var id = $(xp+'-form-data-id-'+i).val();
                    $(xp+'-data-info').append(`<div class="delete">${id}</div>`);

                    $(xp+'-img-'+i).remove();
                }

            });
            $(xp+'-img-edit-'+i).on('click', function(e){
                $(xp+'-dlg-edit').dialog('open').dialog('doLayout').dialog('center');
                $(xp+'-form-edit-no').numberspinner('setValue', $(xp+'-form-data-no-'+i).val());
                $(xp+'-form-edit-text').textbox('setValue', $(xp+'-form-data-text-'+i).val());
                $(xp+'-form-edit-img').attr('src', xURL($(xp+'-form-data-file-'+i).val()));

                $(xp+'-form-edit-text').textbox('textbox').focus();

                $(xp+'-dlg-edit-save').linkbutton({iconCls:'fa fa-check', plain:false, onClick:function(){
                    //console.log(i);
                    var no = $(xp+'-form-edit-no').numberspinner('getValue');
                    var text = $(xp+'-form-edit-text').textbox('getValue');
                    data[i].file_no = no;
                    data[i].file_ket = text;

                    var id = $(xp+'-form-data-id-'+i).val();
                    var _no = $(xp+'-form-data-no-'+i).val();
                    var _text = $(xp+'-form-data-text-'+i).val();
                    if(no != _no || text != _text){
                        $(xp+'-data-info').append(`<div class="update">${id}</div>`);
                    }else{
                        $(xp+'-dlg-edit').dialog('close');
                    }

                    if(opt.onUpdate != undefined){
                        if(typeof opt.onUpdate == 'function'){
                            opt.onUpdate(data[i]);
                        }else{
                            $.messager.confirm('Konfirmasi', 'Simpan perubahan?', function(c){
                                if (c){
                                    var post = $.extend({_state:'update_lampiran', _inputs:{file_no:no, file_ket:text}, _id:data[i].id}, opt.onUpdate.post);
                                    xPost(opt.onUpdate.url, post, 'Mengubah lampiran...', function(r){
                                        __onUpdate();
                                        xMsgSlide(r.message.title, r.message.body);
                                    });
                                }
                            });
                        }
                    }else{
                        __onUpdate();
                    }
                    function __onUpdate(){
                        $(xp+'-ket-'+i).html(`[${no}] ${(text.length > 80 ? text.substring(0,79)+'...' : text)}`);

                        $(xp+'-form-data-no-'+i).val(no);
                        $(xp+'-form-data-text-'+i).val(text);
                        $(xp+'-dlg-edit').dialog('close');
                    }
                }});
            });
        }
    }
    function _getData(){
        var p = x.replace('#', '');
        var xp = '#'+p;
        $(xp).find('.'+p+'-img').each(function(i, e){
            data[i] = xFormData(xp+'-form-data-'+(i+1));
        });
        return data;
    }
    function _getNew(){
        var d = _getData();
        var n = [];
        $.each(d, function(i, img){
            if(xIsEmpty(img.id)){
                n.push(img);
            }
        });
        return n;
    }
    function _getUpdate(){
        var p = x.replace('#', '');
        var xp = '#'+p;
        var d = {
            insert:_getNew(), 
            update:[], 
            delete:[], 
        };
        $(xp+'-data-info').find('.delete').each(function(i, e){
            var id = $(e).text();
            var ada = false;
            $.each(d.delete, function(j, dd){
                if(dd == id){
                    ada = true;
                }
            });
            if(!ada){
                d.delete.push(id);
            }
        });
        var data = _getData();
        var update = [];
        $(xp+'-data-info').find('.update').each(function(i, e){
            var id = $(e).text();
            var ada = false;
            $.each(d.delete, function(j, dd){
                if(dd == id){
                    ada = true;
                }
            });
            if(!ada){
                $.each(data, function(j, img){
                    if(img.id == id){
                        update[img.id] = {
                            id:img.id, 
                            data:{file_no:img.file_no, file_ket:img.file_ket}
                        };
                        return;
                    }
                });
            }
        });
        $.each(update, function(i, up){
            if(up != undefined){
                d.update.push(up);
            }
        });
        return d;
    }
    switch(opt){
        case 'getData':
            return _getData();
            break;
        case 'getNew':
            return _getNew();
            break;
        case 'getUpdate':
            return _getUpdate();
            break;
    }
}
function xUploadFoto(target, opt){
    var t = $('#'+target);
    var x = '#x-upload-foto-'+target;
    //console.log(t.find(x).length);
    if(t.find(x).length == 0){
        _render();
    }
    function _render(){
        var p = x.replace('#', '');
        var xp = '#'+p;

        var w = opt.width != undefined ? opt.width : '250px';
        var h = opt.height != undefined ? opt.height : '250px';

        t.append(`
            <div id="${p}">
                <div style="margin:auto; width:${w}; text-align:center; padding-top:5px; ">
                    <div style="padding-top:3px; width:${w}; height:${h}; position: relative; border:1px solid #ccc; margin:2px; ">
                        <img id="${p}-img" style="width:100%; height:100%; object-fit: contain; ">
                        <div id="${p}-size" style="position: absolute; top: 5px; left: 5px; background:orange; padding:2px 5px;"></div>
                        <div style="position: absolute; top: 5px; right: 5px;"> 
                            <a id="${p}-search" href="javascript:;" class="textbox-icon icon-search"></a>
                            <a id="${p}-remove" href="javascript:;" class="textbox-icon icon-clear"></a>
                        </div>
                        <div style="position: absolute; bottom: 0px; left: 0px; padding:2px 5px; height:40px; width:100%; ">
                            <a id="${p}-upload" href="javascript:void(0)" iconCls="fa fa-upload">Upload</a>
                        </div>
                    </div>
                </div>
                <form id="${p}-form" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="file_name">
                    <input type="hidden" name="file_url">
                    <input type="hidden" name="file_size">
                </form>
            </div>
            <input id="${p}-file" type="hidden" style="display:none; ">
        `);
        $(xp).panel({fit:true, border:false, cls:''});
        
        if(opt.foto != undefined && !xIsEmpty(opt.foto)){
            $(xp+'-img').attr('src', xURL(opt.foto));
            $(xp+'-size').hide();
            $(xp+'-form').form('load', {file_url:opt.foto});
        }else{
            __reset();
        }

        $(xp+'-search').on('click', function(e){
            xDialog({title:'Foto', iconCls:'fa fa-eye', content:`<img src="${$(xp+'-img').attr('src')}" height="100%" width="100%" style="object-fit: contain;">`});
        });
        $(xp+'-remove').on('click', function(e){
            if(opt.foto != undefined){
                $.messager.confirm('Konfirmasi', 'Hapus foto?', function(c){
                    if (c){ 
                        __reset();
                    }
                });
            }else{
                __reset();
            }
        });

        $(xp+'-upload').linkbutton({onClick:function(){
            var fileId = $(xp+'-file').filebox('options').fileboxId;
            $('#'+fileId)[0].click();
        }});
        $(xp+'-file').filebox({
            required:false, readonly:false, accept:['.png','.jpg','.jpeg'], buttonText:'Cari', icons:[], width:0, 
            onChange: function (n, o){
                if(n != ''){
                    __onUpload();
                }
            }
        });

        function __reset(){
            $(xp+'-form').form('clear');
            $(xp+'-img').attr('src', xURL('uploads/apps/no-avatar.png'));

            $(xp+'-size').hide();
            $(xp+'-search').hide();
            $(xp+'-remove').hide();
        }
        function __onUpload(){
            var path = opt.path != undefined ? opt.path : '_path';
            var post = opt.post != undefined ? opt.post : [];
            var url = opt.url != undefined ? opt.url : xURL('up/foto');
            var files = $(xp+'-file').filebox('files');
            var formData = new FormData();
            for(var i=0; i<files.length; i++){
                formData.append('_file', files[i], files[i].name);
            }
            formData.append('_path', path);
            $.each(post, function(k, v){
                formData.append(k, v);
            });
            $.ajax({
                url:url,
                type:'post',
                data:formData,
                contentType:false,
                processData:false,
                beforeSend: function(){
                    var dlg = $.messager.progress({msg: `<img src="${xLoader}" style="height:50px"><br>Upload file`});
                    $.messager.progress('bar').hide();
                    dlg.dialog('resize');
                }, 
                complete: function(){
                    $.messager.progress('close');
                }, 
                success:function(r){
                    console.log(r);
                    if(r.status == true){
                        var img = r.data;
                        $(xp+'-form').form('load', img);
                        $(xp+'-img').attr('src', xURL(img.file_url));
                        $(xp+'-size').html(img.file_size);
                        $(xp+'-size').show();
                        $(xp+'-search').show();
                        $(xp+'-remove').show();
                        $(xp+'-file').filebox('clear');
                    }else{
                        $.messager.alert(r.message.title, r.message.body, r.message.type);
                    }
                }, 
                error:xError
            }); 
        }
    }
    switch(opt){
        case 'getData':
            var d = xFormData(x+'-form');
            //console.log(d)
            if(xIsEmpty(d.file_url)){
                d.file_url = 'uploads/apps/no-avatar.png';
            }
            return d;
            break;
    }
}
function xUploadImage(target, opt){
    var t = $('#'+target);
    var x = '#x-upload-image-'+target;
    //console.log(t.find(x).length);
    if(t.find(x).length == 0){
        _render();
    }
    function _render(){
        var p = x.replace('#', '');
        var xp = '#'+p;

        var w = opt.width != undefined ? opt.width : '250px';
        var h = opt.height != undefined ? opt.height : '250px';
        var ta = opt.align != undefined ? opt.align : 'center';

        t.append(`
            <div id="${p}" style="">
                <div style="margin:auto; width:${w}; text-align:${ta}; padding-top:5px; ">
                    <div style="padding-top:3px; width:${w}; height:${h}; position: relative; border:1px solid #ccc; margin:2px; ">
                        <img id="${p}-img" style="width:100%; height:100%; object-fit: contain; ">
                        <div id="${p}-size" style="position: absolute; top: 5px; left: 5px; background:orange; padding:2px 5px;"></div>
                        <div style="position: absolute; top: 5px; right: 5px;"> 
                            <a id="${p}-search" href="javascript:;" class="textbox-icon icon-search"></a>
                            <a id="${p}-remove" href="javascript:;" class="textbox-icon icon-clear"></a>
                        </div>
                        <div style="position: absolute; bottom: 0px; left: 0px; padding:2px 5px; height:40px; width:100%; ">
                            <a id="${p}-upload" href="javascript:void(0)" iconCls="fa fa-upload">Upload</a>
                        </div>
                    </div>
                </div>
                <form id="${p}-form" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="file_name">
                    <input type="hidden" name="file_url">
                    <input type="hidden" name="file_size">
                </form>
            </div>
            <input id="${p}-file" type="hidden" style="display:none; ">
        `);
        $(xp).panel({fit:true, border:false, cls:''});
        
        if(opt.image != undefined && !xIsEmpty(opt.image)){
            $(xp+'-img').attr('src', xURL(opt.image));
            $(xp+'-size').hide();
            $(xp+'-form').form('load', {file_url:opt.image});
        }else{
            __reset();
        }

        $(xp+'-search').on('click', function(e){
            xDialog({title:'Image', iconCls:'fa fa-eye', content:`<img src="${$(xp+'-img').attr('src')}" height="100%" width="100%" style="object-fit: contain;">`});
        });
        $(xp+'-remove').on('click', function(e){
            if(opt.image != undefined){
                $.messager.confirm('Konfirmasi', 'Hapus image?', function(c){
                    if (c){ 
                        __reset();
                    }
                });
            }else{
                __reset();
            }
        });

        $(xp+'-upload').linkbutton({onClick:function(){
            var fileId = $(xp+'-file').filebox('options').fileboxId;
            $('#'+fileId)[0].click();
        }});
        $(xp+'-file').filebox({
            required:false, readonly:false, accept:['.png','.jpg','.jpeg','.gif'], buttonText:'Cari', icons:[], width:0, 
            onChange: function (n, o){
                if(n != ''){
                    __onUpload();
                }
            }
        });

        function __reset(){
            $(xp+'-form').form('clear');
            $(xp+'-img').attr('src', xURL('uploads/apps/no-image.png'));

            $(xp+'-size').hide();
            $(xp+'-search').hide();
            $(xp+'-remove').hide();
        }
        function __onUpload(){
            var path = opt.path != undefined ? opt.path : '_path';
            var post = opt.post != undefined ? opt.post : [];
            var url = opt.url != undefined ? opt.url : xURL('up/image');
            var files = $(xp+'-file').filebox('files');
            var formData = new FormData();
            for(var i=0; i<files.length; i++){
                formData.append('_file', files[i], files[i].name);
            }
            formData.append('_path', path);
            $.each(post, function(k, v){
                formData.append(k, v);
            });
            $.ajax({
                url:url,
                type:'post',
                data:formData,
                contentType:false,
                processData:false,
                beforeSend: function(){
                    var dlg = $.messager.progress({msg: `<img src="${xLoader}" style="height:50px"><br>Upload file`});
                    $.messager.progress('bar').hide();
                    dlg.dialog('resize');
                }, 
                complete: function(){
                    $.messager.progress('close');
                }, 
                success:function(r){
                    console.log(r);
                    if(r.status == true){
                        var img = r.data;
                        $(xp+'-form').form('load', img);
                        $(xp+'-img').attr('src', xURL(img.file_url));
                        $(xp+'-size').html(img.file_size);
                        $(xp+'-size').show();
                        $(xp+'-search').show();
                        $(xp+'-remove').show();
                        $(xp+'-file').filebox('clear');
                    }else{
                        $.messager.alert(r.message.title, r.message.body, r.message.type);
                    }
                }, 
                error:xError
            }); 
        }
    }
    switch(opt){
        case 'getData':
            var d = xFormData(x+'-form');
            //console.log(d)
            if(xIsEmpty(d.file_url)){
                d.file_url = 'uploads/apps/no-image.png';
            }
            return d;
            break;
    }
}
function xUploadFile(tag, opt, mobile = false){
    var t = $('body');
    var tag = 'x-upload-file-'+tag;
    var tagId = '#'+tag;
    console.log(t.find(tagId).length);
    var accept = [];
    if(opt.accept != undefined){
        accept = opt.accept;
    }
    if(t.find(tagId).length == 0){
        mobile = false;
        if(opt.mobile != undefined){
            mobile = opt.mobile;
        }
        t.append(`
            <div id="${tag}">
                <form id="${tag}-form" method="post" enctype="multipart/form-data">
                    <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 3px; ">
                        ${xFormItem('File', xInput(tag+'-file'))}
                        ${xFormItem('Size', xInput(tag+'-size'))}
                    </table>
                </form>
            </div>
            <div id="${tag}-act">
                <a id="${tag}-upload" href="javascript:void(0)" class="${xColor}"></a>${mobile == true ? ' ' : ''}<a id="${tag}-cancel" href="javascript:void(0)"></a>
            </div>
        `);
        $(tagId+'-file').filebox({
            required:false, readonly:false, accept:accept, buttonText:'<span style="padding:10px; ">Cari</span>', icons:[], width:'100%', multiline:true, height:60, 
            onChange: function (n, o){
                if(n != ''){
                    var files = $(tagId+'-file').filebox('files');
                    $(tagId+'-size').textbox('setValue', `${Math.round((files[0].size / 1024))} KB`);
                }
            }
        });
        xTextbox(tag+'-size', {readonly:true, icons:[], });

        var _opt = {
            modal:true,closed:true,cache:false,resizable:false,maximizable:false,cls:xColor,
            title:'Upload',iconCls:'fa fa-upload',width:'90%',height:175,buttons:tagId+'-act', 
        };
        if(mobile){
            $.extend(_opt, {iconCls:'', inline:false,});
        }
        if(opt.dialog != undefined){
            $.extend(_opt, opt.dialog);
        }
        $(tagId).dialog(_opt);
    }
    //actions
    xLinkbutton(tagId+'-upload', {text:'Upload', iconCls:'fa fa-upload', plain:false, onClick:function(){
        var files = $(tagId+'-file').filebox('files');
        if(files.length == 0){
            if(mobile){
                xMsg('', 'Cari file yang akan diupload');
            }else{
                xMsgWarning('Cari file yang akan diupload');
            }
            return;
        }
        var formData = new FormData();
        for(var i=0; i<files.length; i++){
            formData.append('_file', files[i], files[i].name);
        }
        formData.append('_path', opt.path);
        formData.append('_accept', accept);
        if(opt.post != undefined){
            $.each(opt.post, function(k, v){
                formData.append(k, v);
            });
        }
        console.log(files);
        $.ajax({
            url:opt.url != undefined ? opt.url : xURL('up/file'),
            type:'post',
            data:formData,
            contentType:false,
            processData:false,
            beforeSend: function(){
                var dlg = $.messager.progress({msg: `<img src="${xLoader}" style="height:50px"><br>Upload file`});
                $.messager.progress('bar').hide();
                dlg.dialog('resize');
            }, 
            complete: function(){
                $.messager.progress('close');
            }, 
            success:function(r){
                console.log(r);
                if(r.status == true){
                    $(tagId).form('clear');
                    $(tagId).dialog('close');
                    if(opt.onUpload != undefined){
                        opt.onUpload(r.data);
                    }else{
                        xMsg('', 'File telah diupload');
                    }
                }else{
                    $.messager.alert(r.message.title, r.message.body, r.message.type);
                }
            }, 
            error:xError
        }); 
    }});
    xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:function(){
        $(tagId).dialog('close');
    }});
    //dialog  
    $(tagId).dialog('open').dialog('doLayout').dialog('center');
} 
function xImgManager(target, tag, opt){
    var t = `${tag}`;
    var x = `#${t}`;
    if($('body').find(x).length == 0){
        if(target == 'body'){
            $('body').append(`
                <div id="${t}-panel" style="padding:0px; "></div>
            `);
        }
        _layout();
    }
    function _layout(){
        $(x+'-panel').panel({
            fit:true, border:false, cls:'', 
            content:`
                <div id="${t}-list" class="easyui-panel" data-options="fit:true, border:false, header:'#${t}-header', footer:'#${t}-footer', cls:'' "></div>
                <div id="${t}-header" style="height: 40px; padding: 3px 2px;">
                    <div style="float: left;">
                        
                    </div>
                    <div id="${t}-extra-act-l" style="float: left;"></div>
                    <div class="datagrid-btn-separator"></div>
                    <div style="float: right;">
                        <input id="${t}-search" type="text">
                        <div id="${t}-search-menu"></div>
                        <a id="${t}-export" href="javascript:void(0)"></a>
                        <div id="${t}-export-item" style="width:150px;">
                            <div data-options="iconCls:'fa fa-file-pdf-o', name:'pdf'" >Export to PDF</div>
                            <div data-options="iconCls:'fa fa-file-excel-o', name:'excel'" >Export to Excel</div>
                        </div>
                    </div>
                </div>
                <div id="${t}-footer" style="height: 40px; padding: 3px 2px;">
                    <div id="${t}-pagination"></div>
                </div>
            `
        });
        //pagination
        var pagination = $.extend({pageSize:10, pageNumber:1, pageList:[10,20,50,100], total:0}, opt.pagination);
        pagination.onSelectPage = function(pageNumber, pageSize){
            //$(this).pagination('loading');
            //console.log('pageNumber:'+pageNumber+',pageSize:'+pageSize);
            //content
            _load();
            //$(this).pagination('loaded');
        };
        //searchbox
        //console.log(opt.searchbox)
        if(opt.searchbox != undefined){
            var sb = opt.searchbox;
            $.each(sb.fields, function(i, f){
                $(x+'-search-menu').append(`<div data-options="name:'${f.name}'">${f.title}</div>`);
            });
            $(x+'-search').searchbox({
                width:sb.width, prompt:sb.prompt, menu:x+'-search-menu', 
                searcher:function(v,n){
                    //content
                    $(x+'-pagination').pagination(pagination).pagination('select');
                }, 
                icons:[{
                    iconCls:'icon-clear', 
                    handler:function(e){
                        var target = $(e.data.target);
                        target['searchbox']('clear');
                        target['searchbox']('textbox').focus();
                    }
                }]
            }).searchbox('selectName', sb.default);
        }else{
            $(x+'-search').hide();
        }
        //export
        if(opt.export != undefined){
            xMenubutton(x+'-export', {menu:x+'-export-item',iconCls:'icon-more',hasDownArrow:false});
            $($(x+'-export').menubutton('options').menu).menu({
                onClick:function(item){
                    if(item.name == 'pdf'){
                        _onExportPDF();
                    }
                    if(item.name == 'excel'){
                        _onExportExcel();
                    }
                }
            });
        }else{
            $(x+'-export').hide();
            $(x+'-export-item').hide();
        }
        //content
        $(x+'-pagination').pagination(pagination).pagination('select');
    }
    function _load(){
        var searchbox = []; 
        if(opt.searchbox != undefined){
            searchbox = [{code:'LIKE', type:'STR', fields:$(x+'-search').searchbox('getName'), values:$(x+'-search').searchbox('getValue')}]
        }
        var filters = {
            query:[], 
            searchbox:searchbox, 
        };
        if(opt.list.filters != undefined){
            $.each(opt.list.filters.query, function(i, q){
                filters.query.push(q);
            });
            $.each(opt.list.filters.searchbox, function(i, s){
                filters.searchbox.push(s);
            });
        }
        if(opt.list.post == undefined){
            opt.list.post = {};
        }
        var pagination = $(x+'-pagination').pagination('options');
        opt.list.post.page = Number(pagination.pageNumber) == 0 ? 1 : pagination.pageNumber;
        opt.list.post.rows = pagination.pageSize;
        var post = $.extend({_state:'data', _filters:filters}, opt.list.post);
        console.log(post);
        xPost(xURL(opt.list.url), post, 'Mencari data...', function(r){
            if(typeof opt.list.on == 'function'){
                opt.list.on(r);
            }else{
                _content(r.data);
            }
        });
    }
    function _content(d){
        var content = ``;
        var type = 'url';
        if(opt.list.type != undefined){
            type = opt.list.type;
        }
        $.each(d.rows, function(i, r){
            var actions = ``;
            if(opt.actions.search != undefined){
                actions += `<a id="${t}-img-search-${i}" href="javascript:;" class="textbox-icon icon-search"></a>`;
            }
            if(opt.actions.edit != undefined){
                actions += `<a id="${t}-img-edit-${i}" href="javascript:;" class="textbox-icon icon-edit"></a>`;
            }
            if(opt.actions.remove != undefined){
                actions += `<a id="${t}-img-remove-${i}" href="javascript:;" class="textbox-icon icon-clear"></a>`;
            }
            content += `
                <div id="${t}-img-${i}" class="img" style="float:left; padding-top:3px; width:230px; height:230px; position: relative; border:1px solid #ccc; margin:5px;  ">
                    <img id="${t}-img-file-${i}" src="${type == 'url' ? xURL(r.file_url) : r.file_url}" style="width:100%; height:100%; object-fit: contain; cursor:pointer; ">
                    <div style="position: absolute; top: 5px; left: 5px; background:orange; padding:2px 5px; font-size:10px; ">
                        ${r.file_title}
                    </div>
                    <div style="position: absolute; top: 5px; right: 5px;"> 
                        ${actions}
                    </div>
                    <div id="${t}-info-${i}" style="position: absolute; bottom: 55px; left: 5px; padding:2px 5px; background:orange; font-size:10px; ${type == 'url' ? '' : 'display:none;'}">
                        ${r.file_size}
                    </div>
                    <div id="${t}-ket-${i}" style="position: absolute; bottom: 0px; left: 0px; background:#f5f5f5; padding:2px 5px; border-top:1px solid #ccc; height:50px; width:100%; ">
                        ${(r.file_ket.length > 80 ? r.file_ket.substring(0,79)+'...' : r.file_ket)}
                    </div>
                </div>
            `;
        });
        $(x+'-list').panel({
            fit:true, border:false, cls:'', 
            content:content
        });
        $(x+'-pagination').pagination({total:d.total});
        $.each(d.rows, function(i, r){
            if(opt.actions.search != undefined){
                $(x+'-img-search-'+i).on('click', function(e){
                    if(typeof opt.actions.search == 'function'){
                        opt.actions.search(r);
                    }else{
                        xDialog({
                            title:`${r.file_title}`, iconCls:'fa fa-eye', content:`
                                <img src="${type == 'url' ? xURL(r.file_url) : r.file_url}" height="100%" width="100%" style="object-fit: contain;">
                            `
                        });
                    }
                });
                $(x+'-img-file-'+i).on('click', function(e){
                    $(x+'-img-search-'+i).click();
                });
            }
            if(opt.actions.edit != undefined){
                $(x+'-img-edit-'+i).on('click', function(e){
                    if(typeof opt.actions.edit == 'function'){
                        opt.actions.edit(r);
                    }
                });
            }
            if(opt.actions.remove != undefined){
                $(x+'-img-remove-'+i).on('click', function(e){
                    if(typeof opt.actions.remove == 'function'){
                        opt.actions.remove(r);
                    }
                });
            }
        });
    }
}
function xFileManager(target, tag, opt){
    var t = `${tag}`;
    var x = `#${tag}`;
    if($(target).find(x).length == 0){
        $(target).append(`
            <div id="${t}-panel" style="padding:0px; "></div>
        `);
        console.log('crete')
        _layout();
    }
    function _layout(){
        //panel
        $(x+'-panel').panel({
            fit:true, border:false, cls:'c5', 
            content:`
                <div id="${t}-list" class="easyui-panel" data-options="fit:true, border:false, header:'#${t}-header', footer:'#${t}-footer', cls:'' "></div>
                <div id="${t}-header" style="height: 40px; padding: 3px 2px; ">
                    <div style="float: left;">
                        ${xLink(tag+'-upload', 'Upload')}
                    </div>
                    <div id="${t}-extra-act-l" style="float: left;"></div>
                    <div class="datagrid-btn-separator"></div>
                    <div style="float: right;">
                        <input id="${t}-search" type="text">
                        <div id="${t}-search-menu"></div>
                        <a id="${t}-export" href="javascript:void(0)"></a>
                        <div id="${t}-export-item" style="width:150px;">
                            <div data-options="iconCls:'fa fa-file-pdf-o', name:'pdf'" >Export to PDF</div>
                            <div data-options="iconCls:'fa fa-file-excel-o', name:'excel'" >Export to Excel</div>
                        </div>
                    </div>
                </div>
                <div id="${t}-footer" style="height: 34px; ">
                    <div id="${t}-pagination"></div>
                </div>
            `
        });
        $(x+'-header').removeClass('panel-header');
        $(x+'-header').addClass('datagrid-toolbar');
        $(x+'-footer').removeClass('panel-footer');
        //searchbox
        //console.log(opt.searchbox)
        if(opt.searchbox != undefined){
            var sb = opt.searchbox;
            $.each(sb.fields, function(i, f){
                $(x+'-search-menu').append(`<div data-options="name:'${f.name}'">${f.title}</div>`);
            });
            $(x+'-search').searchbox({
                width:sb.width, prompt:sb.prompt, menu:x+'-search-menu', 
                searcher:function(v,n){
                    //content
                    $(x+'-pagination').pagination(pagination).pagination('select');
                }, 
                icons:[{
                    iconCls:'icon-clear', 
                    handler:function(e){
                        var target = $(e.data.target);
                        target['searchbox']('clear');
                        target['searchbox']('textbox').focus();
                    }
                }]
            }).searchbox('selectName', sb.default);
        }else{
            $(x+'-search').hide();
        }
        //export
        if(opt.export != undefined){
            xMenubutton(x+'-export', {menu:x+'-export-item',iconCls:'icon-more',hasDownArrow:false});
            $($(x+'-export').menubutton('options').menu).menu({
                onClick:function(item){
                    if(item.name == 'pdf'){
                        _onExportPDF();
                    }
                    if(item.name == 'excel'){
                        _onExportExcel();
                    }
                }
            });
        }else{
            $(x+'-export').hide();
            $(x+'-export-item').hide();
        }
        //pagination
        if(opt.pagination != undefined){
            var pagination = $.extend({pageSize:10, pageNumber:1, pageList:[10,20,50,100], total:0}, opt.pagination);
            pagination.onSelectPage = function(pageNumber, pageSize){
                _load();
            };
        }else{
            $(x+'-footer').hide();
        }
        $(x+'-pagination').pagination(pagination).pagination('select');
        $(x+'-pagination').addClass('datagrid-pager');
        //actions
        if(opt.actions.upload != undefined){
            xLinkbutton(tagId+'-upload', {iconCls:'fa fa-upload', plain:true, onClick:_onUpload});
        }

    }
    function _load(){
        var searchbox = []; 
        if(opt.searchbox != undefined){
            searchbox = [{code:'LIKE', type:'STR', fields:$(x+'-search').searchbox('getName'), values:$(x+'-search').searchbox('getValue')}]
        }
        var filters = {
            query:[], 
            searchbox:searchbox, 
        };
        if(opt.list.filters != undefined){
            $.each(opt.list.filters.query, function(i, q){
                filters.query.push(q);
            });
            $.each(opt.list.filters.searchbox, function(i, s){
                filters.searchbox.push(s);
            });
        }
        if(opt.list.post == undefined){
            opt.list.post = {};
        }
        var pagination = $(x+'-pagination').pagination('options');
        opt.list.post.page = Number(pagination.pageNumber) == 0 ? 1 : pagination.pageNumber;
        opt.list.post.rows = pagination.pageSize;
        var post = $.extend({_state:'data', _filters:filters}, opt.list.post);
        console.log(post);
        xPost(xURL(opt.list.url), post, 'Mencari data...', function(r){
            if(typeof opt.list.on == 'function'){
                opt.list.on(r);
            }else{
                _content(r.data);
            }
        });
    }
    function _content(d){
        var content = ``;
        var type = 'url';
        if(opt.list.type != undefined){
            type = opt.list.type;
        }
        $.each(d.rows, function(i, r){
            var actions = ``;
            if(opt.actions.search != undefined){
                actions += `<a id="${t}-img-search-${i}" href="javascript:;" class="textbox-icon icon-search"></a>`;
            }
            if(opt.actions.edit != undefined){
                actions += `<a id="${t}-img-edit-${i}" href="javascript:;" class="textbox-icon icon-edit"></a>`;
            }
            if(opt.actions.remove != undefined){
                actions += `<a id="${t}-img-remove-${i}" href="javascript:;" class="textbox-icon icon-clear"></a>`;
            }
            content += `
                <div id="${t}-img-${i}" class="img" style="float:left; padding-top:3px; width:230px; height:230px; position: relative; border:1px solid #ccc; margin:5px;  ">
                    <img id="${t}-img-file-${i}" src="${type == 'url' ? xURL(r.file_url) : r.file_url}" style="width:100%; height:100%; object-fit: contain; cursor:pointer; ">
                    <div style="position: absolute; top: 5px; left: 5px; background:orange; padding:2px 5px; font-size:10px; ">
                        ${r.file_title}
                    </div>
                    <div style="position: absolute; top: 5px; right: 5px;"> 
                        ${actions}
                    </div>
                    <div id="${t}-info-${i}" style="position: absolute; bottom: 55px; left: 5px; padding:2px 5px; background:orange; font-size:10px; ${type == 'url' ? '' : 'display:none;'}">
                        ${r.file_size}
                    </div>
                    <div id="${t}-ket-${i}" style="position: absolute; bottom: 0px; left: 0px; background:#f5f5f5; padding:2px 5px; border-top:1px solid #ccc; height:50px; width:100%; ">
                        ${(r.file_ket.length > 80 ? r.file_ket.substring(0,79)+'...' : r.file_ket)}
                    </div>
                </div>
            `;
        });
        $(x+'-list').panel({
            fit:true, border:false, cls:'', 
            content:content
        });
        $(x+'-pagination').pagination({total:d.total});
        $.each(d.rows, function(i, r){
            if(opt.actions.search != undefined){
                $(x+'-img-search-'+i).on('click', function(e){
                    if(typeof opt.actions.search == 'function'){
                        opt.actions.search(r);
                    }else{
                        xDialog({
                            title:`${r.file_title}`, iconCls:'fa fa-eye', content:`
                                <img src="${type == 'url' ? xURL(r.file_url) : r.file_url}" height="100%" width="100%" style="object-fit: contain;">
                            `
                        });
                    }
                });
                $(x+'-img-file-'+i).on('click', function(e){
                    $(x+'-img-search-'+i).click();
                });
            }
            if(opt.actions.edit != undefined){
                $(x+'-img-edit-'+i).on('click', function(e){
                    if(typeof opt.actions.edit == 'function'){
                        opt.actions.edit(r);
                    }
                });
            }
            if(opt.actions.remove != undefined){
                $(x+'-img-remove-'+i).on('click', function(e){
                    if(typeof opt.actions.remove == 'function'){
                        opt.actions.remove(r);
                    }
                });
            }
        });
    }
    function _onUpload(){

    }
}
function xDatagrid(target, tag, opt){
    if(target !== 'body'){
        target = '#' + target;
    }
    var tagId = '#' + tag;
    //panel
    $(target).append(`
        <div id="${tag}-panel" style="padding-top:0px;">
            <table id="${tag}-grid"></table>
            <div id="${tag}-toolbar" style="height: 40px; padding: 5px 4px; ">
                <div style="float: left;">
                    ${xLink(tag+'-add', 'Tambah')} 
                </div>
                <div id="${tag}-extra-act-l" style="float: left;"></div>
                <div class="datagrid-btn-separator"></div>
                <div style="float: left;">
                    ${xLink(tag+'-edit', 'Edit')} 
                    ${xLink(tag+'-delete', 'Hapus')} 
                </div>
                <div id="${tag}-extra-act-c" style="float: left;"></div>
                <div style="float: right;">
                    <input id="${tag}-selectbox" type="text">
                    <input id="${tag}-datebox" type="text">
                    <input id="${tag}-search" type="text">
                    <div id="${tag}-search-menu"></div>
                    <a id="${tag}-export" href="javascript:void(0)"></a>
                    <div id="${tag}-export-item" style="width:150px;">
                        <div data-options="iconCls:'fa fa-file-pdf-o', name:'pdf'" >Export to PDF</div>
                        <div data-options="iconCls:'fa fa-file-excel-o', name:'excel'" >Export to Excel</div>
                    </div>
                </div>
                <div id="${tag}-extra-act-r" style="float: right; padding-right:10px; "></div>
            </div>
        </div>
    `);    
    $(tagId+'-panel').panel({fit:true, border:false, });
    //actions
    var actions = opt.actions;
    xLinkbutton(tagId+'-add', {iconCls:'fa fa-plus', plain:true, onClick:_onAdd});
    xLinkbutton(tagId+'-edit', {iconCls:'fa fa-pencil', plain:true});
    xLinkbutton(tagId+'-delete', {iconCls:'fa fa-trash', plain:true});
    //selectbox
    if(opt.selectbox != undefined){
        xInputEnum(tag+'-selectbox', {
            required:false, width:opt.selectbox.width, url:opt.selectbox.url, prompt:opt.selectbox.prompt, value:opt.selectbox.value, 
            icons:[{
                iconCls:'icon-clear', 
                handler:function(e){
                    var target = $(e.data.target);
                    target['combobox']('clear');
                    target['combobox']('textbox').focus();
                }
            }], 
            onChange(){
                $(tagId+'-grid').datagrid('load'); 
            }
        });
    }else{
        $(tagId+'-selectbox').hide();
    }
    //datebox
    if(opt.datebox != undefined){
        xDatebox(tag+'-datebox', {
            required:false, width:opt.datebox.width, prompt:opt.datebox.prompt, value:opt.datebox.value, 
            icons:[{
                iconCls:'icon-clear', 
                handler:function(e){
                    var target = $(e.data.target);
                    target['datebox']('clear');
                    target['datebox']('textbox').focus();
                }
            }], 
            onChange(){
                $(tagId+'-grid').datagrid('load'); 
            }
        });
    }else{
        $(tagId+'-datebox').hide();
    }
    //searchbox
    //console.log(opt.searchbox)
    if(opt.searchbox != undefined){
        var sb = opt.searchbox;
        $.each(sb.fields, function(i, f){
            $(tagId+'-search-menu').append(`<div data-options="name:'${f.name}'">${f.title}</div>`);
        });
        $(tagId+'-search').searchbox({
            width:sb.width, prompt:sb.prompt, menu:tagId+'-search-menu', 
            searcher:function(v,n){
                $(tagId+'-grid').datagrid('load'); 
            }, 
            icons:[{
                iconCls:'icon-clear', 
                handler:function(e){
                    var target = $(e.data.target);
                    target['searchbox']('clear');
                    target['searchbox']('textbox').focus();
                }
            }]
        }).searchbox('selectName', sb.default);
    }else{
        $(tagId+'-search').hide();
    }
    //export
    if(actions.export != undefined){
        xMenubutton(tagId+'-export', {menu:tagId+'-export-item',iconCls:'icon-more',hasDownArrow:false});
        $($(tagId+'-export').menubutton('options').menu).menu({
            onClick:function(item){
                if(item.name == 'pdf'){
                    _onExportPDF();
                }
                if(item.name == 'excel'){
                    _onExportExcel();
                }
            }
        });
    }else{
        $(tagId+'-export').hide();
        $(tagId+'-export-item').hide();
    }
    //datagrid
    var idField = opt.datagrid.idField;
    var _opt = {
        fit:true, border:false, fitColumns:true, fixRowHeight:true, singleSelect:false, ctrlSelect:true, collapsible:false, striped:true, nowrap:true, 
        loadMsg:'Mencari data, silahkan tunggu!', emptyMsg:'Data tidak ditemukan!', toolbar:tagId+'-toolbar', checkbox:true, 
        rownumbers:true, pagination:true, pageList:[10, 20, 30, 40, 50, 100], multiSort:false, remoteSort:false, 
        method:'post', 
        onBeforeLoad: function(p){
            p._state = 'data';
            p._filters = _getFilters();
            //console.log(p)
        }, 
        onLoadSuccess: function(d){
            if(d.error != undefined){
                xError({status:'---', statusText:'Exception', responseText:d.error});
            }
            
            if(opt.datagrid.showFooter != undefined){
                if(opt.datagrid.showFooter){
                    opt.onFooter(this, d);
                }
            }
            
            if(actions.detail){
                $(this).datagrid('getPanel').find('.act-detail').each(function(){
                    $(this).linkbutton({onClick:_onDetail});
                });
            }

            $(this).datagrid('fixColumnSize').datagrid('clearChecked');
            if(opt.searchbox != undefined){
                $(tagId+'-search').searchbox('textbox').focus();
            };
        },
        onLoadError: xError, 
        onCheck: _onCheck, 
        onCheckAll: _onCheck, 
        onUncheck: _onCheck,
        onUncheckAll: _onCheck, 
        onDblClickRow: function(i, r){
            if(actions.edit){
                $(tagId+'-edit').click();
            }
        }, 
    }
    $.extend(_opt, opt.datagrid);
    var frozen_columns = [];
    if(_opt.checkbox){
        frozen_columns = [{field:'_ck', checkbox:true}];
    }
    if(actions.detail){
        frozen_columns.push({
            field:'_act', title:'Tindakan', width:80, 
            formatter: function(v,r,i){
                var f = actions.detail.id != undefined ? actions.detail.id : idField;
                return `<a href="javascript:void(0)" class="act-detail" iconCls="fa fa-external-link-square" plain="true" row-id="${r[f]}">Detail</a> `;
            }
        });
    }
    $.each(_opt.frozenColumns[0], function(i, c){
        frozen_columns.push(c);
    });
    _opt.frozenColumns = [frozen_columns];
    //console.log(_opt.frozenColumns);
    $(tagId+'-grid').datagrid(_opt);

    function _getFilters(){


        var selectbox = []; 
        if(opt.selectbox != undefined){
            selectbox = [{code:'EQUAL', type:'STR', fields:opt.selectbox.field, values:$(tagId+'-selectbox').combobox('getValue')}]
        }

        var datebox = []; 
        if(opt.datebox != undefined){
            var dateboxCode = 'EQUAL';
            if(opt.datebox.code != undefined){
                dateboxCode = opt.datebox.code;
            }
            datebox = [{code:dateboxCode, type:'DATE', fields:opt.datebox.field, values:$(tagId+'-datebox').datebox('getValue')}]
        }

        var searchbox = []; 
        if(opt.searchbox != undefined){
            searchbox = [{code:'LIKE', type:'STR', fields:$(tagId+'-search').searchbox('getName'), values:$(tagId+'-search').searchbox('getValue')}]
        }
        
        var filters = {
            query:[], 
            selectbox:selectbox, 
            datebox:datebox, 
            searchbox:searchbox, 
        };
        if(opt.filters != undefined){
            $.each(opt.filters.query, function(i, q){
                filters.query.push(q);
            });
            $.each(opt.filters.searchbox, function(i, s){
                filters.searchbox.push(s);
            });

            if(typeof opt.filters.onSearch == 'function'){
                filters = opt.filters.onSearch(filters);
            }
        }
        
        //console.log(filters)
        return filters;
    }

    function _onCheck(){
        var rows = $(tagId+'-grid').datagrid('getChecked');
        if(rows.length > 0){
            $(tagId+'-edit').linkbutton({onClick:_onEdit}).linkbutton('enable');
            $(tagId+'-delete').linkbutton({onClick:_onDelete}).linkbutton('enable');
        }else{
            $(tagId+'-edit').linkbutton('disable');
            $(tagId+'-delete').linkbutton('disable');
        }
    }
    function _onAdd(){
        if(typeof actions.add == 'function'){
            actions.add();
        }else{
            console.log('_onAdd');
            _setForm('add');
        }
    }
    function _onEdit(){
        var slc = $(tagId+'-grid').datagrid('getSelected');
        if(typeof actions.edit == 'function'){
            actions.edit(slc);
        }else{
            var post = $.extend({_state:'edit', _id:slc[idField]}, actions.edit.post);
            console.log(post);
            xPost(xURL(actions.edit.url), post, 'Menyiapkan data...', function(r){
                if(typeof actions.edit.on == 'function'){
                    actions.edit.on(r);
                }else{
                    _setForm('edit', r.data);
                }
            });
        }
    }
    function _onDelete(){
        var slc = $(tagId+'-grid').datagrid('getChecked');
        if(typeof actions.delete == 'function'){
            actions.delete(slc);
        }else{
            var post = {_state:'delete', _ids:[]};
            for(var i=0; i<slc.length; i++){
                post._ids.push(slc[i][idField]);
            }
            $.extend(post, actions.delete.post);
            console.log(post);
            $.messager.confirm('Konfirmasi', 'Data yang sudah dihapus tidak dapat dikembalikan, hapus '+slc.length+' baris data yang dipilih?', function(c){
                if (c){
                    xPost(xURL(actions.delete.url), post, 'Menghapus data...', function(r){
                        if(typeof actions.delete.on == 'function'){
                            actions.delete.on(r);
                        }else{
                            $(tagId+'-grid').datagrid('reload');
                            if(r.message.body == undefined){
                                xMsgSlide('Informasi', r.message);
                            }else{
                                $.messager.alert(r.message.title, r.message.body, r.message.type);
                            }
                        }
                    });
                }
            });
        }
    }
    function _onExportPDF(){
        var post = {_state: 'export_pdf', _filters:_getFilters()};
        $.extend(post, actions.export.pdf.post);
        console.log(post);
        if(typeof actions.export.pdf == 'function'){
            actions.export.pdf(post);
        }else{
            xPost(xURL(actions.export.pdf.url), post, 'Membuat PDF...', function(r){
                if(typeof actions.export.pdf.on == 'function'){
                    actions.export.pdf.on(r);
                }else{
                    xPDF('Export to PDF', r.data.file_site);
                }
            });
        }
    }
    function _onExportExcel(){
        var post = {_state:'export_excel', _filters:_getFilters()};
        $.extend(post, actions.export.excel.post);
        console.log(post);
        if(typeof actions.export.excel == 'function'){
            actions.export.excel(post);
        }else{
            xPost(xURL(actions.export.excel.url), post, 'Membuat Excel...', function(r){
                if(typeof actions.export.excel.on == 'function'){
                    actions.export.excel.on(r);
                }else{
                    xDownload(r.data.file_name, r.data.file_site);
                }
            });
        }
    }
    function _onDetail(){
        var id = $(this).attr('row-id');
        if(typeof actions.detail == 'function'){
            actions.detail(id);
        }else{
            if(typeof actions.detail.on == 'function'){
                actions.detail.on(id);
            }else{
                iMenuTabOpen(`${actions.detail.title}${id}`, `${actions.detail.url}/${id}`);
            }
        }
    }
    //hide actions
    if(!actions.add){
        $(tagId+'-add').hide();
    }
    if(!actions.edit){
        $(tagId+'-edit').hide();
    }
    if(!actions.delete){
        $(tagId+'-delete').hide();
    }
    if(actions.export){
        var _export = $(tagId+'-export').menubutton('options').menu;
        if(!actions.export.pdf){
            var _export_pdf = $(_export).menu('findItem', {name:'pdf'});
            $(_export_pdf).menu('disableItem', _export_pdf.target);
        }
        if(!actions.export.excel){
            var _export_excel = $(_export).menu('findItem', {name:'excel'});
            $(_export_excel).menu('disableItem', _export_excel.target);
        }
    }
}
function xForm(target, tag, opt, style = 'desktop'){
    if(target !== 'body'){
        target = '#' + target;
    }
    var tagId = '#' + tag;
    //console.log($(target).find(tagId+'-dialog').length);
    if($(target).find(tagId+'-dialog').length == 0){
        $(target).append(`
            <div id="${tag}-dialog"></div>
            <div id="${tag}-dialog-buttons">
                <a id="${tag}-dialog-save" href="javascript:void(0)"></a>${style == 'mobile' ? ' ' : ''}<a id="${tag}-dialog-cancel" href="javascript:void(0)"></a>
            </div>
        `); 
        $(tagId+'-dialog').dialog({
            modal:true,closed:true,cache:false,resizable:true,maximizable:true,cls:xColor,
            title:'Form Dialog',iconCls:'fa fa-navicon',width:'90%',height:'90%',buttons:tagId+'-dialog-buttons', 
        });
    }
    //actions
    xLinkbutton(tagId+'-dialog-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:_onSave});
    $(tagId+'-dialog-save').addClass(xColor);
    xLinkbutton(tagId+'-dialog-cancel', {text:'Batal', iconCls:'', plain:false, onClick:_onCancel});
    //dialog  
    $(tagId+'-dialog').dialog(opt.dialog).dialog('open').dialog('doLayout').dialog('center');
    if(opt.onContent){
        opt.onContent();
    }
    function _onSave(){
        if(typeof opt.onSave == 'function'){
            opt.onSave(post);
        }else{
            if(!$(tagId+'-form').form('enableValidation').form('validate')){
                return false;
            }
            var formData = xFormData(tagId+'-form');
            if(opt.onSave.old != undefined){
                var row = opt.onSave.old;
                var change = false;
                $.each(formData, function(f, v){
                    if(v != row[f] && f != 'password'){
                        change = true;
                        return;
                    }
                    if(f == 'password' && !xIsEmpty(v)){
                        change = true;
                        return;
                    }
                });
                if(!change){
                    xMsgSlide('Informasi', 'Tidak ada perubahan data!');
                    return;
                }
            }
            var inputs = formData;
            if(opt.onSave.prefix != undefined){
                inputs = {};
                inputs[opt.onSave.prefix] = formData;
            }
            var post = {_state:'save', _inputs:inputs, _id:opt.id};
            $.extend(post, opt.onSave.post);
            console.log(post);
            $.messager.confirm('Konfirmasi', 'Simpan data?', function(c){
                if (c){ 
                    xPost(xURL(opt.onSave.url), post, 'Menyimpan data...', function(r){
                        if(typeof opt.onSave.on == 'function'){
                            opt.onSave.on(r);
                        }else{
                            $(tagId+'-dialog').dialog('close'); 
                            $(tagId+'-grid').datagrid('reload');
                            xMsgSlide(r.message.title, r.message.body, r.message.type);
                        }
                    });
                }
            });
        }
    }
    function _onCancel(){
        $(tagId+'-dialog').dialog('close');
    }
}
function xFormItem(title, input, width='150px', max_width='200px'){
    return `
        <tr>
            <td class="csm-form-title" style="width:${width}; max-width:${max_width}; ">${title}</td>
            <td class="csm-form-input">
                ${input}
            </td>
        </tr>
    `;
}
function xViewItem(title, text, width='150px', max_width='200px'){
    return `
        <tr>
            <td class="csm-view-title" style="width:${width}; max-width:${max_width}; ">${title}</td>
            <td class="csm-view-text">
                ${text}
            </td>
        </tr>
    `;
}
// Input
function xInput(name, id='', type='text'){
    return `<input id="${id == '' ? name : id}" name="${name}" type="${type}">`;
}
function xInputUI(id, input, opt){
    var target = $('#'+id);
    var _opt = {required:false, readonly:false, width:'100%', height:22, prompt:'', multiline:false};
    target[input]($.extend(_opt, opt));
}
function xCombobox(id, opt){
    var _opt = {prompt:'Pilih', valueField:'id', textField:'text', groupField:'', panelHeight:'auto', panelMinHeight:100, panelMaxHeight:200, mode:'local'};
    xInputUI(id, 'combobox', $.extend(_opt, opt));
}
function xTextbox(id, opt){
    var _opt = {};
    xInputUI(id, 'textbox', $.extend(_opt, opt));
}
function xDatebox(id, opt){
    var _opt = {prompt:'dd-mm-yyyy', parser:xDateParser, formatter:xDateFormatter, validType:'tgl[\'ID\']'};
    xInputUI(id, 'datebox', $.extend(_opt, opt));
}
function xNumberbox(id, opt){
    var _opt = {precision:0, groupSeparator:'', decimalSeparator:'', prefix:''};
    xInputUI(id, 'numberbox', $.extend(_opt, opt));
}
function xNumberspinner(id, opt){
    var _opt = {precision:0, groupSeparator:'', decimalSeparator:'', prefix:''};
    xInputUI(id, 'numberspinner', $.extend(_opt, opt));
}
function xTimespinner(id, opt){
    var _opt = {prompt:'hh-ii'};
    xInputUI(id, 'timespinner', $.extend(_opt, opt));
}

// Page
function xLink(id, text){
    return `<a id="${id}" href="javascript:void(0)">${text}</a>`;
}
function xLinkbutton(target, opt){
    $(target).linkbutton($.extend({plain:true}, opt));
}
function xMenubutton(target, opt){
    $(target).menubutton($.extend({plain:true}, opt));
}
function xIsExistsDataRow(_callback){
    if(xIsEmpty(xData.row)){
        xMsgErr('Terjadi kesalahan, halaman tidak ditemukan!');
        setTimeout(function(){
            window.parent.parent.parent.parent.parent.parent.parent.parent.parent.iMenuTabClose();
        }, 1500);
        return;
    }
    _callback();
}
function xPageDataSetup(key, _callback){
    if(xIsEmpty(xData[key])){
        xMsgErr('Terjadi kesalahan, halaman tidak ditemukan!');
        setTimeout(function(){
            window.parent.parent.parent.parent.parent.parent.parent.parent.parent.iMenuTabClose();
        }, 1500);
        return;
    }
    _callback(xData[key]);
}
function xTabFolder(title, link, pl = 0, pr = 0){
    var cUrl = xURL(link);
    return `<div title="${title}" iconCls="fa fa-folder" style="padding-left:${pl}px; padding-right:${pr}px;" data-options="contentURL:'${cUrl}'"></div>`;
}

// Index
function iMenuTabOpen(title, link, icon = '', closable = true){
    window.parent.parent.parent.parent.parent.parent.parent.parent.parent.iMenuTab(title, link, icon, closable);
}
function iMenuTabRefresh(){
    window.parent.parent.parent.parent.parent.parent.parent.parent.parent.iMenuTabReload();
}




