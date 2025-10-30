function appendDlg(tag){
	if($('body').find(tagId+'-dlg').length == 0){
   	    $('body').append(`
   	        <div id="${tag}-dlg"></div>
   	        <div id="${tag}-dlg-btn">
   	            <div id="${tag}-dlg-nav" style="float:left; font-size:10px; color:#000; text-align:left;  "></div>
   	            <div id="${tag}-dlg-act" style="float:left; font-size:10px; color:#000; text-align:left; margin-left:10px; "></div>
   	            <a id="${tag}-save" href="javascript:void(0)" class="${xColor}"></a>
   	            <a id="${tag}-cancel" href="javascript:void(0)"></a>
   	        </div>
   	    `);
   	}
}
function cInput(name, prefix=''){
    return `<input name="${name}" id="${name}${!xIsEmpty(prefix) ? '_' : ''}${prefix}" type="text" style="width:50px; ">`;
}
function cInputClear(e){
	var target = $(e.data.target);
	var plugin = xInputType(target);
    target[plugin]('clear');
    target[plugin]('textbox').focus();
}
function cInputRules(tag){
	var tagId = '#' + tag; 
	var firstFocus = false;
	var fm = $(tagId+'-form').serializeArray();
	for(var x = 0; x < fm.length; x++){
		const target = $('#'+fm[x].name);
        const plugin = xInputType(target);
        const opts = target[plugin]('options');
        const isCombo = plugin == 'combobox' ? true : false;
        const isFind = opts.find ? true : false;
        
        var icons = [];
        if(!opts.readonly){
        	if(opts.find){
        		icons = [{
        			iconCls:'icon-clear', handler:cInputClear
        		},{
        			iconCls:'icon-search', handler:opts.findPanel
        		}];
        	}else{
        		icons = [{iconCls:'icon-clear', handler:cInputClear}];
        	}
        }
        target[plugin]({icons: icons, });

        if(!opts.readonly){
        	if(!firstFocus){
        		firstFocus = {target:target, plugin:plugin};
        	}

        	if(opts.maxlength){
        		target[plugin]('textbox').attr('maxlength', opts.maxlength);
        	}
        	
        	if(opts.uppercase){
        		target[plugin]('textbox').bind('keyup', function(e){
	            	this.value = this.value.toUpperCase();
	            });
        	}
        	if(opts.datetext){
        		target[plugin]('textbox').bind('keyup', function(e){
	            	this.value = datetextFormater(e, this);
	            });
	            target[plugin]('textbox').bind('keypress', function(e){
	            	this.value = datetextFormater(e, this);
	            });
        	}

        	const next = {};
        	for(var n = x; n < fm.length; n++){
        		if(fm[n+1] == undefined){
		        	next.target = $('#'+tag+'-save');
		        	next.plugin = 'linkbutton';
		        }else{
		        	const tn = $('#'+fm[n+1].name);
			        const pn = xInputType(tn);
			        const on = tn[pn]('options'); 
	        		if(!on.readonly){
	        			next.target = tn;
		        		next.plugin = pn;
		        		break;
	        		}
		        }
        	}
        	const back = {};
        	for(var b = x; b >= 0; b--){
        		if(fm[b-1] !== undefined){
        			const tb = $('#'+fm[b-1].name);
				    const pb = xInputType(tb);
				    const ob = tb[pb]('options'); 
		        	if(!ob.readonly){
		        		back.target = tb;
			        	back.plugin = pb;
			        	break;
		        	}
        		}
        	}

        	target[plugin]('textbox').bind('focus', function(e){
	            navInfo(isCombo, isFind);
	            //console.log(back.plugin, next.plugin)
	        });
	        target[plugin]('textbox').bind('keydown', function(e){
	           	if(isCombo){
	           		if(target.combobox('panel').is(':visible')){
	           			return;
	           		}
	           		if (e.ctrlKey && e.keyCode == 66){ 
	           			e.preventDefault();
	            		target.combobox('showPanel');
		            }
	           	}
	           	if (e.keyCode == 13 || e.keyCode == 27 || e.keyCode == 40){
	           		if(e.keyCode == 13 && opts.findEnter){
	           			opts.findPanel();
	           		}

	           		if(next.plugin == 'linkbutton'){
                    	next.target.focus();
	                }else{
	                    next.target[next.plugin]('textbox').focus();
	                }
	           	}else if (e.keyCode == 38){
	           		if(back.target !== undefined){
	           			back.target[back.plugin]('textbox').focus();
	           		}
	           	}else if (isFind && e.ctrlKey && e.keyCode == 70){ 
	           		e.preventDefault();
	           		opts.findPanel();
	           	}
	        });
        }
	}
	if(!firstFocus){
		$('#'+tag+'-save').focus();
	}else{
		firstFocus.target[firstFocus.plugin]('textbox').focus();
	}

	//common
	function navInfo(isCombo, isFind){
  	    $(tagId+'-dlg-nav').html(`
  	        Esc/Tab/Enter/<i class="fa fa-arrow-down"></i>: Selanjutnya<br>
  	        <i class="fa fa-arrow-up"></i>: Sebelumnya
  	    `);
  	    var act = '';
  	    if(isCombo){
  	    	act += 'Ctrl+B: List<br>';
  	    }
  	    if(isFind){
  	        act += 'Ctrl+F: Cari<br>';
  	    }
  	    $(tagId+'-dlg-act').html(act);
  	}
  	function datetextFormater(e, x){
   	    if(!isNaN(e.key) || e.key == '/'){
   	        var v = x.value;
   	        if(v.length == 1 && v == '/'){
   	            v = '';
   	        }else if(v.length == 2){
   	            if(e.key == '/'){
   	                v = '0' + v;
   	            }else{
   	                v += '/';
   	            }
   	        }else if(v.length == 3){
   	            if(v.substr(2, 1) != '/'){
   	                v = v.substr(0, 2) + '/' + v.substr(2, 1);
   	            }
   	        }else if(v.length == 5){
   	            if(e.key == '/'){
   	                v = v.substr(0, 3) + '0' + v.substr(3, 2);
   	            }else{
   	                v += '/';
   	            }
   	        }else if(v.length == 6){
   	            if(v.substr(5, 1) != '/'){
   	                v = v.substr(0, 5) + '/' + v.substr(5, 1);
   	            }
   	        }
   	        if(v.length > 0){
   	            var dt = v.split('/');
   	            if(dt[0] && parseInt(dt[0]) > 31){
   	                v = '';
   	            }else if(dt[1] && parseInt(dt[1]) > 12){
   	                v = dt[0] + '/';
   	            }
   	        }
   	        x.value = v;
   	    }else{
   	        if(e.keyCode !== 13 && e.keyCode !== 27 && e.keyCode !== 40 && e.keyCode !== 38){   
   	            console.log(e.keyCode)
   	            x.value = x.value.substr(0, x.value.length -1);
   	        }
   	    }
   	    return x.value;
   	}
}
function cInputFirstFocus(tag){
	var tagId = '#' + tag; 
	var fm = $(tagId+'-form').serializeArray();
	for(var x = 0; x < fm.length; x++){
		const target = $('#'+fm[x].name);
        const plugin = xInputType(target);
        const opts = target[plugin]('options');
        if(!opts.readonly){
        	target[plugin]('textbox').focus();
        	break;
        }
  	}
}
function dlgRules(tag){
	const tagId = '#' + tag; 
	const dlg = $(tagId+'-dlg');
	dlg.dialog('dialog').attr('tabIndex','-1').bind('focus', function(e){
   	    $(tagId+'-dlg-nav').html(`
   	        Ctrl+Z: Ubah<br>
   	    `);
   	    $(tagId+'-dlg-act').html(`
   	        Ctrl+S: Simpan<br>
   	        Ctrl+X: Batal
   	    `);
   	});
   	dlg.dialog('dialog').attr('tabIndex','-1').bind('keydown', function(e){
   	    if($(document.activeElement).find(tagId+'-dlg').length > 0){
   	        console.log(`Dlg ${tagId}:`, e.ctrlKey, e.keyCode)
   	        if (e.ctrlKey && e.keyCode == 90){ //CTRL+Z
   	            e.preventDefault();
   	            cInputFirstFocus(tag);
   	        }else if (e.ctrlKey && e.keyCode == 83){ //CTRL+S
   	            e.preventDefault();
   	            $(tagId+'-save').click();
   	        }else if (e.ctrlKey && e.keyCode == 88){ //CTRL+X
   	            e.preventDefault();
   	            $(tagId+'-cancel').click();
   	        }
   	    }
   	});
}
function actRules(tag){
	const tagId = '#' + tag;
	$(tagId+'-save').bind('focus', function(e){
        $(tagId+'-dlg-nav').html(`
            Esc/Tab/<i class="fa fa-arrow-right"></i>: Batal<br>
            <i class="fa fa-arrow-up"></i>: Ubah
        `);
        $(tagId+'-dlg-act').html(`
            Ctrl+S/Enter: Simpan<br>
            Ctrl+X: Batal
        `);
    });
    $(tagId+'-save').bind('keydown', function(e){
        console.log('save: ', e.keyCode)
        if (e.keyCode == 38){
            cInputFirstFocus(tag);
        }else if (e.ctrlKey && e.keyCode == 83){ //CTRL+S
   	        e.preventDefault();
   	        $(tagId+'-save').click();
   	    }else if ((e.keyCode == 27 || e.keyCode == 39) || (e.ctrlKey && e.keyCode == 88)){ //CTRL+X
   	        e.preventDefault();
   	        $(tagId+'-cancel').focus();
   	    }
    });

   	$(tagId+'-cancel').bind('focus', function(e){
   	    $(tagId+'-dlg-nav').html(`
   	        <i class="fa fa-arrow-left"></i>: Simpan<br>
   	        <i class="fa fa-arrow-up"></i>: Ubah
   	    `);
   	    $(tagId+'-dlg-act').html(`
   	        Ctrl+S: Simpan<br>
   	        Ctrl+X/Enter: Batal
   	    `);
   	});
   	$(tagId+'-cancel').bind('keydown', function(e){
   	    console.log('cancel: ', e.keyCode)
   	    if (e.keyCode == 38){
            cInputFirstFocus(tag);
        }else if ((e.keyCode == 37) || (e.ctrlKey && e.keyCode == 83)){ //CTRL+S
        	e.preventDefault();
   	        $(tagId+'-save').focus();
   	    }else if (e.ctrlKey && e.keyCode == 88){ //CTRL+X
   	    	e.preventDefault();
   	        $(tagId+'-cancel').click();
   	    }
   	});
}

function findKodeMerek(opts){
	var tag = 'findKodeMerek';
   	var tagId = '#' + tag; 
   	
   	appendDlg(tag);

   	xLinkbutton(tagId+'-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:onSave, });
   	xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:onCancel, });

   	$(tagId+'-dlg').dialog({
    	title:opts.title, width:700, height: 540, top:5, modal:true, buttons:tagId+'-dlg-btn', 
    	content: `
    	    <div class="easyui-panel" style="padding:2px; " data-options="fit:true, border:false">
    	        <div class="easyui-layout" data-options="fit:true, ">
    	        	<div data-options="region:'north', border:false, height:60">
    	        		<form id="${tag}-form" method="post" enctype="multipart/form-data" class="x-form">
		                    <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
		    	                <tr>
		    	                    <td class="csm-form-title" style="width:90px; ">KODE MEREK</td>
		    	                    <td class="csm-form-input" style="width:210px; ">${cInput('kd_merek_kb_find')}</td>
		    	                    <td class="csm-form-title" style="width:90px; ">NAMA MODEL/TIPE</td>
		    	                    <td class="csm-form-input">${cInput('nm_model_kb_find')}</td>
		    	                </tr>
		    	                <tr>
		    	                    <td class="csm-form-title">NAMA MEREK</td>
		    	                    <td class="csm-form-input">${cInput('nm_merek_kb_find')}</td>
		    	                    <td class="csm-form-title">NAMA JENIS</td>
		    	                    <td class="csm-form-input">${cInput('nm_jenis_kb_find')}</td>
		    	                </tr>
		    	           	</table>
		    	       	</form>
    	        	</div>
    	        	<div data-options="region:'center',title:'',border:false,">
    	        		<table id="${tag}-grid"></table>
    	        	</div>
    	        </div>
    	    </div>
    	`, 
    	onClose:function(){
    	    $(opts.target).textbox('textbox').focus();
    	},
   	});
	const dlg = $(tagId+'-dlg');

	xTextbox('kd_merek_kb_find', {
    	readonly:false, required:false,  width:200, uppercase:true, maxlength:15, 
    	find:true, findPanel: onFind, findEnter:true, 
    });
    xTextbox('nm_merek_kb_find', {
    	readonly:false, required:false,  width:200, uppercase:true, maxlength:30, 
    	find:true, findPanel: onFind, findEnter:true, 
    });
    xTextbox('nm_model_kb_find', {
    	readonly:false, required:false,  width:290, uppercase:true, maxlength:80, 
    	find:true, findPanel: onFind, findEnter:true, 
    });
    xTextbox('nm_jenis_kb_find', {
    	readonly:false, required:false,  width:290, uppercase:true, maxlength:40, 
    	find:true, findPanel: onFind, findEnter:true, 
    });

    $(tagId+'-grid').datagrid({
    	fit:true, border:false, fitColumns:true, fixRowHeight:true, singleSelect:true, ctrlSelect:true, collapsible:false, striped:true, nowrap:true, 
        loadMsg:'Mencari data, silahkan tunggu!', emptyMsg:'Data tidak ditemukan!', checkbox:true, rownumbers:true, pagination:true, pageList:[10, 20, 30, 40, 50, 100], multiSort:false, remoteSort:false, 
        method:'post', idField:'kd_merek_kb', url:xURL('csm/pendaftaran/data_merekkb'), 
       	frozenColumns:[[
       		{field:'ck', checkbox:true}, 
       	    {sortable:true, field:'kd_merek_kb', title:'KODE MEREK'}, 
       	    {sortable:true, field:'nm_merek_kb', title:'NAMA MEREK', align:'left'}, 
       	]], 
       	columns:[[
       	    {sortable:true, field:'nm_model_kb', title:'NAMA MODEL/TIPE', align:'left'}, 
       	    {sortable:true, field:'nm_jenis_kb', title:'NAMA JENIS', align:'right'},
       	]], 
        onBeforeLoad: function(p){
            p.state = 'data';
            p.filters = getFilters();
            //console.log(p)
        }, 
        onLoadSuccess: function(d){
            $(this).datagrid('fixColumnSize').datagrid('clearChecked');
        },
        onLoadError: onError, 
    });

	cInputRules(tag);
	dlgRules(tag);
    actRules(tag);

   	//common
   	function onError(e){
        console.log(e)
    }
    function getFilters(){
    	var form = xFormData(tagId+'-form');
        var filters = form;
        return filters;
    }
    function onFind(){
    	$(tagId+'-grid').datagrid('load');
    }
   	function onSave(){
       	var slc = $(tagId+'-grid').datagrid('getChecked');
       	console.log('onSave:', slc);
       	if(slc.length == 0){
       		return xMsgSlide('Cari Merek Kendaraan', 'Pilih merek untuk melanjutkan!');
       	}
       	dlg.dialog('close').empty();
   		opts.onSave(tag, slc[0]);
   	}
   	function onCancel(){
   		console.log('onCancel');
   		dlg.dialog('close').empty();
   		opts.onCancel(tag);
   	}
}
function findKodeMohon(opts){
	var tag = 'findKodeMohon';
   	var tagId = '#' + tag; 
   	var onClose = false;
   	
   	appendDlg(tag);

   	$(tagId+'-dlg-nav').html(`
       	<i class="fa fa-arrow-up"></i>/<i class="fa fa-arrow-down"></i>: Pilih
    `);
    $(tagId+'-dlg-act').html(`
       	Enter: Simpan<br>
       	Ctrl+X: Batal
   	`);

   	xLinkbutton(tagId+'-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:onSave, });
   	xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:onCancel, });

   	$(tagId+'-dlg').dialog({
    	title:opts.title, width:550, height: 425, top:5, modal:true, buttons:tagId+'-dlg-btn', 
    	content: `
    	    <div id="${tag}-form-panel" class="easyui-panel" style="padding:2px; " data-options="fit:true, border:false">
    	        <form id="${tag}-form" method="post" enctype="multipart/form-data" class="x-form">
                    <input id="list_kd_mohon" name="list_kd_mohon" type="text" style="font-size: 11px; ">
    	        </form> 
    	    </div>
    	`, 
    	onClose:function(){
    	    onClose = true;
    	    $('#list_kd_mohon').combobox('hidePanel');
    	    $(opts.target).textbox('textbox').focus();
    	},
   	});
	const dlg = $(tagId+'-dlg');

	xCombobox('list_kd_mohon', {
   	    required:false, data:opts.data.mohon, panelMaxHeight:300, 
   	    onShowPanel:function(){
   	        //console.log('onShowPanel')
   	    }, 
   	    onHidePanel:function(){
   	        //console.log('onHidePanel', onClose)
   	        if(!onClose){
   	            $('#list_kd_mohon').combobox('showPanel');
   	        }
   	    }, 
   	});
   	$('#list_kd_mohon').combobox('showPanel');
   	$('#list_kd_mohon').combobox('textbox').bind('keydown', function(e){
   	    if (e.ctrlKey && e.keyCode == 88){
   	    	e.preventDefault();
   	        onCancel();
   	    }else if (e.keyCode == 13){
   	        onSave();
   	    }
   	});

   	$('#list_kd_mohon').combobox('textbox').focus();
	
    dlgRules(tag);
    actRules(tag);

    //$(tagId+'-form').form('load', opts.data.form);

   	//common
   	function onSave(){
   		var slc = $('#list_kd_mohon').combobox('getValue');
      	if(slc.length == 0){
      		return xMsgSlide('Daftar Kode Mohon', 'Pilih kode untuk melanjutkan!');
      	}
      	var val = $(opts.target).textbox('getValue').trim().split(',');
      	if(val.length == 1 && val[0] == ''){
      	    val = [];
      	}
      	if(!val.includes(slc)){
      	    val.push(slc);
      	}
      	var text = '';
      	if(val.length > 1){
      		text = val.join(',');
      	}else{
      		text = val[0];
      	}
      	console.log('onSave:', text);
      	dlg.dialog('close').empty();
   		opts.onSave(tag, text);
   	}
   	function onCancel(){
   		console.log('onCancel');
   		dlg.dialog('close').empty();
   		opts.onCancel(tag);
   	}
}

function formBalikNama(opts){
	var tag = 'formBalikNama';
   	var tagId = '#' + tag; 
   	
   	appendDlg(tag);

   	xLinkbutton(tagId+'-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:onSave, });
   	xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:onCancel, });

   	$(tagId+'-dlg').dialog({
    	title:opts.title, width:860, height: 510, top:5, modal:true, buttons:tagId+'-dlg-btn', closable:false, 
    	content: `
    	    <div id="${tag}-form-panel" class="easyui-panel" style="padding:2px; " data-options="fit:true, border:false">
    	        <form id="${tag}-form" method="post" enctype="multipart/form-data" class="x-form">
    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">NO. POLISI</td>
    	                    <td class="csm-form-input">${cInput('no_polisi')}</td>
    	                </tr>
    	            </table>
                    <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">TGL. KWITANSI</td>
    	                    <td class="csm-form-input" >${cInput('tg_kwitansi')}</td>
    	                    <td class="csm-form-title" style="width:130px; ">BBN-II 2x</td>
    	                    <td class="csm-form-input" >${cInput('kd_bbn2_2x')}</td>
    	                    <td class="csm-form-title" style="width:130px; ">TANGGAL</td>
    	                    <td class="csm-form-input" >${cInput('tg_bbn2_2x')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" colspan="6" style="font-weight:bold; ">PEMILIK LAMA</td>
    	                </tr>
    	                <tr>
    	                    <td colspan="6" style="padding-left:10px; ">
    	                    	<table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">NAMA PEMILIK</td>
			    	                    <td class="csm-form-input" colspan="3">${cInput('nm_pemilik_lama')} ${cInput('gelar_depan_lama') + ';' + cInput('gelar_belakang_lama')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >ALAMAT</td>
			    	                    <td class="csm-form-input" colspan="3">${cInput('al_pemilik_lama')}</td>
			    	                </tr>
			    	            </table>
			    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">KODE WILAYAH</td>
			    	                    <td class="csm-form-input" style="width:260px; ">${cInput('kd_wilayah_lama')}</td>
			    	                    <td class="csm-form-title" style="width:100px; ">KEC</td>
			    	                    <td class="csm-form-input">${cInput('kd_kec_lama')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >NO. KTP</td>
			    	                    <td class="csm-form-input">${cInput('no_ktp_lama')}</td>
			    	                    <td class="csm-form-title" >NO. KK</td>
			    	                    <td class="csm-form-input">${cInput('no_kk_lama')}</td>
			    	                </tr>
			    	            </table>
			    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">KODE PEMILIK</td>
			    	                    <td class="csm-form-input" style="width:380px; ">${cInput('kd_jen_milik_lama')}</td>
			    	                    <td class="csm-form-title" style="width:100px; ">PEMILIKAN KE</td>
			    	                    <td class="csm-form-input">${cInput('milik_ke_lama')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">KODE FUNGSI</td>
			    	                    <td class="csm-form-input" colspan="3">${cInput('kd_fungsi_lama')}</td>
			    	                </tr>
			    	            </table>
    	                    </td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" colspan="6" style="font-weight:bold; ">PEMILIK BARU</td>
    	                </tr>
    	                <tr>
    	                    <td colspan="6" style="padding-left:10px; ">
    	                    	<table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">NAMA PEMILIK</td>
			    	                    <td class="csm-form-input" colspan="3">${cInput('nm_pemilik_baru')} ${cInput('gelar_depan_baru') + ';' + cInput('gelar_belakang_baru')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >ALAMAT</td>
			    	                    <td class="csm-form-input" colspan="3">${cInput('al_pemilik_baru')}</td>
			    	                </tr>
			    	            </table>
			    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">KODE WILAYAH</td>
			    	                    <td class="csm-form-input" style="width:260px; ">${cInput('kd_wilayah_baru')}</td>
			    	                    <td class="csm-form-title" style="width:100px; ">KEC</td>
			    	                    <td class="csm-form-input">${cInput('kd_kec_baru')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >NO. KTP</td>
			    	                    <td class="csm-form-input">${cInput('no_ktp_baru')}</td>
			    	                    <td class="csm-form-title" >NO. KK</td>
			    	                    <td class="csm-form-input">${cInput('no_kk_baru')}</td>
			    	                </tr>
			    	            </table>
			    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">KODE PEMILIK</td>
			    	                    <td class="csm-form-input" style="width:380px; ">${cInput('kd_jen_milik_baru')}</td>
			    	                    <td class="csm-form-title" style="width:100px; ">PEMILIKAN KE</td>
			    	                    <td class="csm-form-input">${cInput('milik_ke_baru')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">KODE FUNGSI</td>
			    	                    <td class="csm-form-input" colspan="3">${cInput('kd_fungsi_baru')}</td>
			    	                </tr>
			    	            </table>
    	                	</td>
    	                </tr>
    	            </table>
    	        </form> 
    	    </div>
    	`, 
    	onClose:function(){
    	    
    	},
   	});
	const dlg = $(tagId+'-dlg');

	xTextbox('no_polisi', {readonly:true, prompt:'BH 1234 XX', width:120, });
	xTextbox('tg_kwitansi', {readonly:false, required:true, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
	xNumberspinner('kd_bbn2_2x', {readonly:false, required:true, width:80, min:0, });
	xTextbox('tg_bbn2_2x', {readonly:false, required:true, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });

	xTextbox('nm_pemilik_lama', {readonly:true, required:false,  width:450, uppercase:true, }); 
   	xTextbox('gelar_depan_lama', {readonly:true, required:false, width:110, prompt:'Gelar Depan', }); 
   	xTextbox('gelar_belakang_lama', {readonly:true, required:false, width:120, prompt:'Gelar Belakang', });
    xTextbox('al_pemilik_lama', {readonly:true, required:false, width:700, uppercase:true, });
    xCombobox('kd_wilayah_lama', {
        readonly:true, data:opts.data.wilayah, width:250, 
        onChange:function(v, o){
            $('#kd_kec_lama').combobox('clear');
            if(!xIsEmpty(v)){
                var d = opts.data.kec.filter(function(r, i){
                    return r.grup.toLowerCase().indexOf(v.toLowerCase()) > -1;
                });
                $('#kd_kec_lama').combobox('loadData', d);
            }
        }, 
    });
    xCombobox('kd_kec_lama', {readonly:true, width:250,});
    xTextbox('no_ktp_lama', {readonly:true, required:false, width:250, });
    xTextbox('no_kk_lama', {readonly:true, required:false, width:250, });
    xCombobox('kd_jen_milik_lama', {readonly:true, required:false, width:370, data:opts.data.jen_milik, });
    xNumberspinner('milik_ke_lama', {readonly:true, required:false, width:80, min:1, });
    xCombobox('kd_fungsi_lama', {readonly:true, required:false, data:opts.data.fungsikb, width: 250, });


    xTextbox('nm_pemilik_baru', {readonly:false, required:true,  width:450, uppercase:true, maxlength:60, }); 
   	xTextbox('gelar_depan_baru', {readonly:false, required:false, width:110, prompt:'Gelar Depan', maxlength:15, }); 
   	xTextbox('gelar_belakang_baru', {readonly:false, required:false, width:120, prompt:'Gelar Belakang', maxlength:15, });
    xTextbox('al_pemilik_baru', {readonly:false, required:true, width:700, uppercase:true, maxlength:80, });
    xCombobox('kd_wilayah_baru', {
        readonly:false, required:true, data:opts.data.wilayah, width:250, 
        onChange:function(v, o){
            $('#kd_kec_baru').combobox('clear');
            if(!xIsEmpty(v)){
                var d = opts.data.kec.filter(function(r, i){
                    return r.grup.toLowerCase().indexOf(v.toLowerCase()) > -1;
                });
                $('#kd_kec_baru').combobox('loadData', d);
            }
        }, 
    });
    xCombobox('kd_kec_baru', {readonly:false, required:true, width:250,});
    xTextbox('no_ktp_baru', {readonly:false, required:true, width:250, maxlength:30, });
    xTextbox('no_kk_baru', {readonly:false, required:true, width:250, maxlength:30, });
    xCombobox('kd_jen_milik_baru', {readonly:false, required:true, width:370, data:opts.data.jen_milik, });
    xNumberspinner('milik_ke_baru', {readonly:false, required:true, width:80, min:1, maxlength:2, });
    xCombobox('kd_fungsi_baru', {readonly:false, required:true, data:opts.data.fungsikb, width: 250, });

    dlgRules(tag);
    actRules(tag);
    cInputRules(tag);

    $(tagId+'-form').form('load', opts.data.form);

   	//common
   	function onSave(){
   		if(!$(tagId+'-form').form('enableValidation').form('validate')){
            return;
        }
       	var form = xFormData(tagId+'-form');
       	console.log('onSave:', form);
   		opts.onSave(tag, form);
   	}
   	function onCancel(){
   		console.log('onCancel');
   		dlg.dialog('close').empty();
   		opts.onCancel(tag);
   	}
}
function formGantiMesin(opts){
	var tag = 'formGantiMesin';
   	var tagId = '#' + tag; 
   	
   	appendDlg(tag);

   	xLinkbutton(tagId+'-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:onSave, });
   	xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:onCancel, });

   	$(tagId+'-dlg').dialog({
    	title:opts.title, width:510, height: 310, top:5, modal:true, buttons:tagId+'-dlg-btn', closable:false, 
    	content: `
    	    <div id="${tag}-form-panel" class="easyui-panel" style="padding:2px; " data-options="fit:true, border:false">
    	        <form id="${tag}-form" method="post" enctype="multipart/form-data" class="x-form">
                    <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">NO. POLISI</td>
    	                    <td class="csm-form-input">${cInput('no_polisi')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" colspan="2" style="font-weight:bold; ">MESIN LAMA</td>
    	                </tr>
    	                <tr>
    	                    <td colspan="2" style="padding-left:10px; ">
			    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">NO. MESIN</td>
			    	                    <td class="csm-form-input" style="width:150px; ">${cInput('no_mesin_lama')}</td>
			    	                    <td style="width:120px; "></td>
			    	                    <td ></td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title">JUMLAH CC</td>
			    	                    <td class="csm-form-input">${cInput('jumlah_cc_lama')} cc</td>
			    	                    <td class="csm-form-title">JUMLAH SUMBU</td>
			    	                    <td class="csm-form-input">${cInput('jumlah_sumbu_lama')}</td>
			    	                </tr>
			    	            </table>
    	                    </td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" colspan="2" style="font-weight:bold; ">MESIN BARU</td>
    	                </tr>
    	                <tr>
    	                    <td colspan="2" style="padding-left:10px; ">
    	                    	<table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">NO. MESIN</td>
			    	                    <td class="csm-form-input" style="width:150px; ">${cInput('no_mesin_baru')}</td>
			    	                    <td style="width:120px; "></td>
			    	                    <td ></td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title">JUMLAH CC</td>
			    	                    <td class="csm-form-input">${cInput('jumlah_cc_baru')} cc</td>
			    	                    <td class="csm-form-title">JUMLAH SUMBU</td>
			    	                    <td class="csm-form-input">${cInput('jumlah_sumbu_baru')}</td>
			    	                </tr>
			    	            </table>
    	                	</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">TGL. GANTI MESIN</td>
    	                    <td class="csm-form-input" >${cInput('tg_gantimesin')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">NOMOR REKOM</td>
    	                    <td class="csm-form-input" >${cInput('no_gantimesin')}</td>
    	                </tr>
    	            </table>
    	        </form> 
    	    </div>
    	`, 
    	onClose:function(){
    	    
    	},
   	});
	const dlg = $(tagId+'-dlg');

	xTextbox('no_polisi', {readonly:true, prompt:'BH 1234 XX', width:120, });
	
	xTextbox('no_mesin_lama', {readonly:true, required:false,  width:350, uppercase:true, }); 
   	xNumberbox('jumlah_cc_lama', {readonly:true, required:false,  width:100, }); 
    xNumberspinner('jumlah_sumbu_lama', {readonly:true, required:false, width:80, min:0, });

    xTextbox('no_mesin_baru', {readonly:false, required:true,  width:350, uppercase:true, maxlength:30, }); 
   	xNumberbox('jumlah_cc_baru', {readonly:false, required:true,  width:100, maxlength:5, }); 
    xNumberspinner('jumlah_sumbu_baru', {readonly:false, required:true, width:80, min:0, maxlength:2, });
    
    xTextbox('tg_gantimesin', {readonly:false, required:true, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
    xTextbox('no_gantimesin', {readonly:false, required:true,  width:250, uppercase:true, }); 

    dlgRules(tag);
    actRules(tag);
    cInputRules(tag);

    $(tagId+'-form').form('load', opts.data.form);

   	//common
   	function onSave(){
   		if(!$(tagId+'-form').form('enableValidation').form('validate')){
            return;
        }
       	var form = xFormData(tagId+'-form');
       	console.log('onSave:', form);
   		opts.onSave(tag, form);
   	}
   	function onCancel(){
   		console.log('onCancel');
   		dlg.dialog('close').empty();
   		opts.onCancel(tag);
   	}
}
function formGantiWarna(opts){
	var tag = 'formGantiWarna';
   	var tagId = '#' + tag; 
   	
   	appendDlg(tag);

   	xLinkbutton(tagId+'-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:onSave, });
   	xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:onCancel, });

   	$(tagId+'-dlg').dialog({
    	title:opts.title, width:510, height: 215, top:5, modal:true, buttons:tagId+'-dlg-btn', closable:false, 
    	content: `
    	    <div id="${tag}-form-panel" class="easyui-panel" style="padding:2px; " data-options="fit:true, border:false">
    	        <form id="${tag}-form" method="post" enctype="multipart/form-data" class="x-form">
                    <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">NO. POLISI</td>
    	                    <td class="csm-form-input">${cInput('no_polisi')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">WARNA LAMA</td>
    	                    <td class="csm-form-input" >${cInput('warna_kb_lama')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">WARNA BARU</td>
    	                    <td class="csm-form-input" >${cInput('warna_kb_baru')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">TGL. GANTI WARNA</td>
    	                    <td class="csm-form-input" >${cInput('tg_gantiwarna')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">NOMOR REKOM</td>
    	                    <td class="csm-form-input" >${cInput('no_gantiwarna')}</td>
    	                </tr>
    	            </table>
    	        </form> 
    	    </div>
    	`, 
    	onClose:function(){
    	    
    	},
   	});
	const dlg = $(tagId+'-dlg');

	xTextbox('no_polisi', {readonly:true, prompt:'BH 1234 XX', width:120, });
	
	xTextbox('warna_kb_lama', {readonly:true, required:false,  width:350, uppercase:true, }); 
    xTextbox('warna_kb_baru', {readonly:false, required:true,  width:350, uppercase:true, maxlength:40, }); 
    
    xTextbox('tg_gantiwarna', {readonly:false, required:true, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
    xTextbox('no_gantiwarna', {readonly:false, required:true,  width:250, uppercase:true, }); 

    dlgRules(tag);
    actRules(tag);
    cInputRules(tag);

    $(tagId+'-form').form('load', opts.data.form);

   	//common
   	function onSave(){
   		if(!$(tagId+'-form').form('enableValidation').form('validate')){
            return;
        }
       	var form = xFormData(tagId+'-form');
       	console.log('onSave:', form);
   		opts.onSave(tag, form);
   	}
   	function onCancel(){
   		console.log('onCancel');
   		dlg.dialog('close').empty();
   		opts.onCancel(tag);
   	}
}
function formGantiAlamat(opts){
	var tag = 'formGantiMesin';
   	var tagId = '#' + tag; 
   	
   	appendDlg(tag);

   	xLinkbutton(tagId+'-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:onSave, });
   	xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:onCancel, });

   	$(tagId+'-dlg').dialog({
    	title:opts.title, width:860, height: 260, top:5, modal:true, buttons:tagId+'-dlg-btn', closable:false, 
    	content: `
    	    <div id="${tag}-form-panel" class="easyui-panel" style="padding:2px; " data-options="fit:true, border:false">
    	        <form id="${tag}-form" method="post" enctype="multipart/form-data" class="x-form">
                    <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">NO. POLISI</td>
    	                    <td class="csm-form-input">${cInput('no_polisi')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" colspan="2" style="font-weight:bold; ">DATA LAMA</td>
    	                </tr>
    	                <tr>
    	                    <td colspan="2" style="padding-left:10px; ">
			    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">ALAMAT</td>
			    	                    <td class="csm-form-input" colspan="3">${cInput('al_pemilik_lama')}</td>
			    	                </tr>
			    	            </table>
			    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">KODE WILAYAH</td>
			    	                    <td class="csm-form-input" style="width:260px; ">${cInput('kd_wilayah_lama')}</td>
			    	                    <td class="csm-form-title" style="width:100px; ">KEC</td>
			    	                    <td class="csm-form-input">${cInput('kd_kec_lama')}</td>
			    	                </tr>
			    	            </table>
    	                    </td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" colspan="2" style="font-weight:bold; ">DATA BARU</td>
    	                </tr>
    	                <tr>
    	                    <td colspan="2" style="padding-left:10px; ">
    	                    	<table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">ALAMAT</td>
			    	                    <td class="csm-form-input" colspan="3">${cInput('al_pemilik_baru')}</td>
			    	                </tr>
			    	            </table>
			    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">KODE WILAYAH</td>
			    	                    <td class="csm-form-input" style="width:260px; ">${cInput('kd_wilayah_baru')}</td>
			    	                    <td class="csm-form-title" style="width:100px; ">KEC</td>
			    	                    <td class="csm-form-input">${cInput('kd_kec_baru')}</td>
			    	                </tr>
			    	            </table>
    	                	</td>
    	                </tr>
    	            </table>
    	        </form> 
    	    </div>
    	`, 
    	onClose:function(){
    	    
    	},
   	});
	const dlg = $(tagId+'-dlg');

	xTextbox('no_polisi', {readonly:true, prompt:'BH 1234 XX', width:120, });
	
	xTextbox('al_pemilik_lama', {readonly:true, required:false, width:700, uppercase:true, });
    xCombobox('kd_wilayah_lama', {
        readonly:true, data:opts.data.wilayah, width:250, 
        onChange:function(v, o){
            $('#kd_kec_lama').combobox('clear');
            if(!xIsEmpty(v)){
                var d = opts.data.kec.filter(function(r, i){
                    return r.grup.toLowerCase().indexOf(v.toLowerCase()) > -1;
                });
                $('#kd_kec_lama').combobox('loadData', d);
            }
        }, 
    });
    xCombobox('kd_kec_lama', {readonly:true, width:250,});

    xTextbox('al_pemilik_baru', {readonly:false, required:true, width:700, uppercase:true, maxlength:80, });
    xCombobox('kd_wilayah_baru', {
        readonly:false, required:true, data:opts.data.wilayah, width:250, 
        onChange:function(v, o){
            $('#kd_kec_baru').combobox('clear');
            if(!xIsEmpty(v)){
                var d = opts.data.kec.filter(function(r, i){
                    return r.grup.toLowerCase().indexOf(v.toLowerCase()) > -1;
                });
                $('#kd_kec_baru').combobox('loadData', d);
            }
        }, 
    });
    xCombobox('kd_kec_baru', {readonly:false, required:true, width:250,});

    dlgRules(tag);
    actRules(tag);
    cInputRules(tag);

    $(tagId+'-form').form('load', opts.data.form);

   	//common
   	function onSave(){
   		if(!$(tagId+'-form').form('enableValidation').form('validate')){
            return;
        }
       	var form = xFormData(tagId+'-form');
       	console.log('onSave:', form);
   		opts.onSave(tag, form);
   	}
   	function onCancel(){
   		console.log('onCancel');
   		dlg.dialog('close').empty();
   		opts.onCancel(tag);
   	}
}
function formRubahFungsi(opts){
	var tag = 'formRubahFungsi';
   	var tagId = '#' + tag; 
   	
   	appendDlg(tag);

   	xLinkbutton(tagId+'-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:onSave, });
   	xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:onCancel, });

   	$(tagId+'-dlg').dialog({
    	title:opts.title, width:550, height: 360, top:5, modal:true, buttons:tagId+'-dlg-btn', closable:false, 
    	content: `
    	    <div id="${tag}-form-panel" class="easyui-panel" style="padding:2px; " data-options="fit:true, border:false">
    	        <form id="${tag}-form" method="post" enctype="multipart/form-data" class="x-form">
                    <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">NO. POLISI</td>
    	                    <td class="csm-form-input">${cInput('no_polisi')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" colspan="2" style="font-weight:bold; ">FUNGSI KENDARAAN LAMA</td>
    	                </tr>
    	                <tr>
    	                    <td colspan="2" style="padding-left:10px; ">
			    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">KODE PEMILIK</td>
			    	                    <td class="csm-form-input">${cInput('kd_jen_milik_lama')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >KODE FUNGSI</td>
			    	                    <td class="csm-form-input">${cInput('kd_fungsi_lama')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >KODE PLAT</td>
			    	                    <td class="csm-form-input">${cInput('kd_plat_lama')}</td>
			    	                </tr>
			    	            </table>
    	                    </td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" colspan="2" style="font-weight:bold; ">FUNGSI KENDARAAN BARU</td>
    	                </tr>
    	                <tr>
    	                    <td colspan="2" style="padding-left:10px; ">
    	                    	<table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">KODE PEMILIK</td>
			    	                    <td class="csm-form-input">${cInput('kd_jen_milik_baru')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >KODE FUNGSI</td>
			    	                    <td class="csm-form-input">${cInput('kd_fungsi_baru')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >KODE PLAT</td>
			    	                    <td class="csm-form-input">${cInput('kd_plat_baru')}</td>
			    	                </tr>
			    	            </table>
    	                	</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">TGL. RUBAH SIFAT</td>
    	                    <td class="csm-form-input" >${cInput('tg_rubahfungsi')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">NOMOR REKOM</td>
    	                    <td class="csm-form-input" >${cInput('no_rubahfungsi')}</td>
    	                </tr>
    	            </table>
    	        </form> 
    	    </div>
    	`, 
    	onClose:function(){
    	    
    	},
   	});
	const dlg = $(tagId+'-dlg');

	xTextbox('no_polisi', {readonly:true, prompt:'BH 1234 XX', width:120, });
	
	xCombobox('kd_jen_milik_lama', {readonly:true, required:false, width:370, data:opts.data.jen_milik, });
    xCombobox('kd_fungsi_lama', {readonly:true, required:false, data:opts.data.fungsikb, width: 250, });
    xCombobox('kd_plat_lama', {readonly:true, required:false, data:opts.data.plat, width: 250, });

    xCombobox('kd_jen_milik_baru', {readonly:false, required:true, width:370, data:opts.data.jen_milik, });
    xCombobox('kd_fungsi_baru', {readonly:false, required:true, data:opts.data.fungsikb, width: 250, });
    xCombobox('kd_plat_baru', {readonly:false, required:true, data:opts.data.plat, width: 250, });
    
    xTextbox('tg_rubahfungsi', {readonly:false, required:true, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
    xTextbox('no_rubahfungsi', {readonly:false, required:true,  width:250, uppercase:true, }); 

    dlgRules(tag);
    actRules(tag);
    cInputRules(tag);

    $(tagId+'-form').form('load', opts.data.form);

   	//common
   	function onSave(){
   		if(!$(tagId+'-form').form('enableValidation').form('validate')){
            return;
        }
       	var form = xFormData(tagId+'-form');
       	console.log('onSave:', form);
   		opts.onSave(tag, form);
   	}
   	function onCancel(){
   		console.log('onCancel');
   		dlg.dialog('close').empty();
   		opts.onCancel(tag);
   	}
}
function formRubahBentuk(opts){
	var tag = 'formRubahBentuk';
   	var tagId = '#' + tag; 
   	
   	appendDlg(tag);

   	xLinkbutton(tagId+'-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:onSave, });
   	xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:onCancel, });

   	$(tagId+'-dlg').dialog({
    	title:opts.title, width:550, height: 465, top:5, modal:true, buttons:tagId+'-dlg-btn', closable:false, 
    	content: `
    	    <div id="${tag}-form-panel" class="easyui-panel" style="padding:2px; " data-options="fit:true, border:false">
    	        <form id="${tag}-form" method="post" enctype="multipart/form-data" class="x-form">
                    <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">NO. POLISI</td>
    	                    <td class="csm-form-input">${cInput('no_polisi')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" colspan="2" style="font-weight:bold; ">DATA LAMA</td>
    	                </tr>
    	                <tr>
    	                    <td colspan="2" style="padding-left:10px; ">
			    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">KODE JENIS</td>
			    	                    <td class="csm-form-input">${cInput('kd_jenis_kb_lama')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >KODE MEREK</td>
			    	                    <td class="csm-form-input">${cInput('kd_merek_kb_lama')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >NAMA MEREK</td>
			    	                    <td class="csm-form-input">${cInput('nm_merek_kb_lama')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >NAMA MODEL/TIPE</td>
			    	                    <td class="csm-form-input">${cInput('nm_model_kb_lama')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >NAMA JENIS</td>
			    	                    <td class="csm-form-input">${cInput('nm_jenis_kb_lama')}</td>
			    	                </tr>
			    	            </table>
    	                    </td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" colspan="2" style="font-weight:bold; ">DATA BARU</td>
    	                </tr>
    	                <tr>
    	                    <td colspan="2" style="padding-left:10px; ">
    	                    	<table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">KODE JENIS</td>
			    	                    <td class="csm-form-input">${cInput('kd_jenis_kb_baru')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >KODE MEREK</td>
			    	                    <td class="csm-form-input">${cInput('kd_merek_kb_baru')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >NAMA MEREK</td>
			    	                    <td class="csm-form-input">${cInput('nm_merek_kb_baru')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >NAMA MODEL/TIPE</td>
			    	                    <td class="csm-form-input">${cInput('nm_model_kb_baru')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >NAMA JENIS</td>
			    	                    <td class="csm-form-input">${cInput('nm_jenis_kb_baru')}</td>
			    	                </tr>
			    	            </table>
    	                	</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">TGL. RUBAH BENTUK</td>
    	                    <td class="csm-form-input" >${cInput('tg_rubahbentuk')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">NOMOR REKOM</td>
    	                    <td class="csm-form-input" >${cInput('no_rubahbentuk')}</td>
    	                </tr>
    	            </table>
    	        </form> 
    	    </div>
    	`, 
    	onClose:function(){
    	    
    	},
   	});
	const dlg = $(tagId+'-dlg');

	xTextbox('no_polisi', {readonly:true, prompt:'BH 1234 XX', width:120, });
	
	xCombobox('kd_jenis_kb_lama', {readonly:true, required:false, width:200, data:opts.data.jeniskb, });
   	xTextbox('kd_merek_kb_lama', {readonly:true, required:false,  width:200, uppercase:true, maxlength:15, });
   	xTextbox('nm_merek_kb_lama', {readonly:true, required:false,  width:300, uppercase:true, maxlength:30, });
   	xTextbox('nm_model_kb_lama', {readonly:true, required:false,  width:380, uppercase:true, maxlength:80, });
   	xTextbox('nm_jenis_kb_lama', {readonly:true, required:false,  width:350, uppercase:true, maxlength:40, });

    xCombobox('kd_jenis_kb_baru', {readonly:false, required:true, width:200, data:opts.data.jeniskb, });
    xTextbox('kd_merek_kb_baru', {
    	readonly:false, required:true,  width:200, uppercase:true, maxlength:15, 
    	find:true, findPanel: function(){
    		console.log('findPanel')
    		findKodeMerek({
    			title: 'CARI MEREK KENDARAAN', 
    			target: '#kd_merek_kb_baru', 
    			onSave:function(tag, slc){
    				$('#kd_merek_kb_baru').textbox('setValue', slc.kd_merek_kb);
    				$('#nm_merek_kb_baru').textbox('setValue', slc.nm_merek_kb);
    				$('#nm_model_kb_baru').textbox('setValue', slc.nm_model_kb);
    				$('#nm_jenis_kb_baru').textbox('setValue', slc.nm_jenis_kb);
    				$('#kd_merek_kb_baru').textbox('textbox').focus();
	            },
	            onCancel:function(tag){
	            	$('#kd_merek_kb_baru').textbox('textbox').focus();
	            }
    		});
    	}
    });
   	xTextbox('nm_merek_kb_baru', {readonly:false, required:true,  width:300, uppercase:true, maxlength:30, });
   	xTextbox('nm_model_kb_baru', {readonly:false, required:true,  width:380, uppercase:true, maxlength:80, });
   	xTextbox('nm_jenis_kb_baru', {readonly:false, required:true,  width:350, uppercase:true, maxlength:40, });
   
    xTextbox('tg_rubahbentuk', {readonly:false, required:true, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
    xTextbox('no_rubahbentuk', {readonly:false, required:true,  width:250, uppercase:true, }); 

    dlgRules(tag);
    actRules(tag);
    cInputRules(tag);

    $(tagId+'-form').form('load', opts.data.form);

   	//common
   	function onSave(){
   		if(!$(tagId+'-form').form('enableValidation').form('validate')){
            return;
        }
       	var form = xFormData(tagId+'-form');
       	console.log('onSave:', form);
   		opts.onSave(tag, form);
   	}
   	function onCancel(){
   		console.log('onCancel');
   		dlg.dialog('close').empty();
   		opts.onCancel(tag);
   	}
}
function formMutasiKeluar(opts){
	var tag = 'formMutasiKeluar';
   	var tagId = '#' + tag; 
   	
   	appendDlg(tag);

   	xLinkbutton(tagId+'-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:onSave, });
   	xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:onCancel, });

   	$(tagId+'-dlg').dialog({
    	title:opts.title, width:550, height: 270, top:5, modal:true, buttons:tagId+'-dlg-btn', closable:false, 
    	content: `
    	    <div id="${tag}-form-panel" class="easyui-panel" style="padding:2px; " data-options="fit:true, border:false">
    	        <form id="${tag}-form" method="post" enctype="multipart/form-data" class="x-form">
                    <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">NO. POLISI</td>
    	                    <td class="csm-form-input">${cInput('no_polisi')}</td>
    	                    <td class="csm-form-title" style="width:120px; ">NO. POLISI LAMA</td>
    	                    <td class="csm-form-input">${cInput('nopol_lama1')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" colspan="4" style="font-weight:bold; ">MUTASI/PINDAH KE</td>
    	                </tr>
    	                <tr>
    	                    <td colspan="4" style="padding-left:10px; ">
			    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">PROVINSI</td>
			    	                    <td class="csm-form-input">${cInput('nm_dati1')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >KAB/KOTA/KODYA</td>
			    	                    <td class="csm-form-input">${cInput('nm_dati2')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >KETERANGAN PINDAH</td>
			    	                    <td class="csm-form-input">${cInput('alasan_mutasi')}</td>
			    	                </tr>
			    	            </table>
    	                    </td>
    	                </tr>
    	                
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">TGL. FISKAL</td>
    	                    <td class="csm-form-input" colspan="3">${cInput('tg_fiskal')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">TGL. SRT. KET. PENGGANTI STNK</td>
    	                    <td class="csm-form-input" colspan="3">${cInput('tg_skpstnk')}</td>
    	                </tr>
    	            </table>
    	        </form> 
    	    </div>
    	`, 
    	onClose:function(){
    	    
    	},
   	});
	const dlg = $(tagId+'-dlg');

	xTextbox('no_polisi', {readonly:true, prompt:'BH 1234 XX', width:120, });
	xTextbox('nopol_lama1', {readonly:false, required:false, prompt:'BH 1234 XX', width:120, });
	
	xTextbox('nm_dati1', {readonly:false, required:true,  width:250, uppercase:true, maxlength:60, });
	xTextbox('nm_dati2', {readonly:false, required:true,  width:350, uppercase:true, maxlength:60, });
	xTextbox('alasan_mutasi', {readonly:false, required:true,  width:350, uppercase:true, maxlength:60, });
    
    xTextbox('tg_fiskal', {readonly:false, required:true, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
    xTextbox('tg_skpstnk', {readonly:false, required:true, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });

    dlgRules(tag);
    actRules(tag);
    cInputRules(tag);

    $(tagId+'-form').form('load', opts.data.form);

   	//common
   	function onSave(){
   		if(!$(tagId+'-form').form('enableValidation').form('validate')){
            return;
        }
       	var form = xFormData(tagId+'-form');
       	console.log('onSave:', form);
   		opts.onSave(tag, form);
   	}
   	function onCancel(){
   		console.log('onCancel');
   		dlg.dialog('close').empty();
   		opts.onCancel(tag);
   	}
}
function formMutasiMasuk(opts){
	var tag = 'formMutasiMasuk';
   	var tagId = '#' + tag; 
   	
   	appendDlg(tag);

   	xLinkbutton(tagId+'-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:onSave, });
   	xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:onCancel, });

   	$(tagId+'-dlg').dialog({
    	title:opts.title, width:550, height: 270, top:5, modal:true, buttons:tagId+'-dlg-btn', closable:false, 
    	content: `
    	    <div id="${tag}-form-panel" class="easyui-panel" style="padding:2px; " data-options="fit:true, border:false">
    	        <form id="${tag}-form" method="post" enctype="multipart/form-data" class="x-form">
                    <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">NO. POLISI</td>
    	                    <td class="csm-form-input">${cInput('no_polisi')}</td>
    	                    <td class="csm-form-title" style="width:120px; ">NO. POLISI LAMA</td>
    	                    <td class="csm-form-input">${cInput('nopol_lama1')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" colspan="4" style="font-weight:bold; ">MUTASI/PINDAH DARI</td>
    	                </tr>
    	                <tr>
    	                    <td colspan="4" style="padding-left:10px; ">
			    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">PROVINSI</td>
			    	                    <td class="csm-form-input">${cInput('nm_dati1')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >KAB/KOTA/KODYA</td>
			    	                    <td class="csm-form-input">${cInput('nm_dati2')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >KETERANGAN PINDAH</td>
			    	                    <td class="csm-form-input">${cInput('alasan_mutasi')}</td>
			    	                </tr>
			    	            </table>
    	                    </td>
    	                </tr>
    	                
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">TGL. FISKAL</td>
    	                    <td class="csm-form-input" colspan="3">${cInput('tg_fiskal')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">TGL. SRT. KET. PENGGANTI STNK</td>
    	                    <td class="csm-form-input" colspan="3">${cInput('tg_skpstnk')}</td>
    	                </tr>
    	            </table>
    	        </form> 
    	    </div>
    	`, 
    	onClose:function(){
    	    
    	},
   	});
	const dlg = $(tagId+'-dlg');

	xTextbox('no_polisi', {readonly:true, prompt:'BH 1234 XX', width:120, });
	xTextbox('nopol_lama1', {readonly:false, required:false, prompt:'BH 1234 XX', width:120, });
	
	xTextbox('nm_dati1', {readonly:false, required:true,  width:250, uppercase:true, maxlength:60, });
	xTextbox('nm_dati2', {readonly:false, required:true,  width:350, uppercase:true, maxlength:60, });
	xTextbox('alasan_mutasi', {readonly:false, required:true,  width:350, uppercase:true, maxlength:60, });
    
    xTextbox('tg_fiskal', {readonly:false, required:true, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
    xTextbox('tg_skpstnk', {readonly:false, required:true, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });

    dlgRules(tag);
    actRules(tag);
    cInputRules(tag);

    $(tagId+'-form').form('load', opts.data.form);

   	//common
   	function onSave(){
   		if(!$(tagId+'-form').form('enableValidation').form('validate')){
            return;
        }
       	var form = xFormData(tagId+'-form');
       	console.log('onSave:', form);
   		opts.onSave(tag, form);
   	}
   	function onCancel(){
   		console.log('onCancel');
   		dlg.dialog('close').empty();
   		opts.onCancel(tag);
   	}
}
function formLelang(opts){
	var tag = 'formLelang';
   	var tagId = '#' + tag; 
   	
   	appendDlg(tag);

   	xLinkbutton(tagId+'-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:onSave, });
   	xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:onCancel, });

   	$(tagId+'-dlg').dialog({
    	title:opts.title, width:550, height: 270, top:5, modal:true, buttons:tagId+'-dlg-btn', closable:false, 
    	content: `
    	    <div id="${tag}-form-panel" class="easyui-panel" style="padding:2px; " data-options="fit:true, border:false">
    	        <form id="${tag}-form" method="post" enctype="multipart/form-data" class="x-form">
                    <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">NO. POLISI</td>
    	                    <td class="csm-form-input">${cInput('no_polisi')}</td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" colspan="2" style="font-weight:bold; ">RISALAH LELANG</td>
    	                </tr>
    	                <tr>
    	                    <td colspan="2" style="padding-left:10px; ">
			    	            <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
			    	                <tr>
			    	                    <td class="csm-form-title" style="width:120px; ">NOMOR</td>
			    	                    <td class="csm-form-input">${cInput('nomor')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >TANGGAL</td>
			    	                    <td class="csm-form-input">${cInput('tgl')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >ASAL KENDARAAN</td>
			    	                    <td class="csm-form-input">${cInput('asal')}</td>
			    	                </tr>
			    	                <tr>
			    	                    <td class="csm-form-title" >NO. POLISI</td>
			    	                    <td class="csm-form-input">${cInput('nopol')}</td>
			    	                </tr>
			    	            </table>
    	                    </td>
    	                </tr>
    	                <tr>
    	                    <td class="csm-form-title" style="width:130px; ">TGL. PEMBAYARAN</td>
    	                    <td class="csm-form-input">${cInput('tg_bayar')}</td>
    	                </tr>
    	            </table>
    	        </form> 
    	    </div>
    	`, 
    	onClose:function(){
    	    
    	},
   	});
	const dlg = $(tagId+'-dlg');

	xTextbox('no_polisi', {readonly:true, prompt:'BH 1234 XX', width:120, });
	
	xTextbox('nomor', {readonly:false, required:true,  width:250, uppercase:true, maxlength:60, });
	xTextbox('tgl', {readonly:false, required:true, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
	xTextbox('asal', {readonly:false, required:true,  width:350, uppercase:true, maxlength:60, });
	xTextbox('nopol', {readonly:false, required:true, prompt:'BH 1234 XX', width:120, });
    
    xTextbox('tg_bayar', {readonly:false, required:true, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
    
    dlgRules(tag);
    actRules(tag);
    cInputRules(tag);

    $(tagId+'-form').form('load', opts.data.form);

   	//common
   	function onSave(){
   		if(!$(tagId+'-form').form('enableValidation').form('validate')){
            return;
        }
       	var form = xFormData(tagId+'-form');
       	console.log('onSave:', form);
   		opts.onSave(tag, form);
   	}
   	function onCancel(){
   		console.log('onCancel');
   		dlg.dialog('close').empty();
   		opts.onCancel(tag);
   	}
}

function formDaftar(opts){
	var tag = 'formDaftar';
   	var tagId = '#' + tag; 
   	
   	appendDlg(tag);

   	xLinkbutton(tagId+'-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:onSave, });
   	xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:onCancel, });

   	$(tagId+'-dlg').dialog({
    	title:opts.title, width:550, height: 425, top:5, modal:true, buttons:tagId+'-dlg-btn', closable:false, 
    	content: `
    	    <div id="${tag}-form-panel" class="easyui-panel" style="padding:2px; " data-options="fit:true, border:false">
    	        <form id="${tag}-form" method="post" enctype="multipart/form-data" class="x-form">
                    <table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
                   	    ${xFormItem('NO. POLISI', cInput('no_polisi'))} 
                   	    ${xFormItem('TGL. DAFTAR', cInput('tg_daftar'))}
                   	    ${xFormItem('NO. URUT DAFTAR', cInput('no_urut_dft'))}
                   	    ${xFormItem('KODE POKJA', cInput('kd_pokja'))}
                   	    ${xFormItem('KODE PERMOHONAN', cInput('kd_mohon'))}
                   	    ${xFormItem('KODE PENDAFTARAN', cInput('kd_daftar'))}
                   	    ${xFormItem('NO. PENDAFTARAN', cInput('no_daftar'))}
                   	    ${xFormItem('KODE PENGURUS', cInput('kd_pengurus'))}
                   	    ${xFormItem('NAMA PEMILIK', cInput('nm_pemilik'))}
                   	    ${xFormItem('NO. KTP', cInput('no_ktp'))}
                   	    ${xFormItem('NO. KK', cInput('no_kk'))}
                   	    ${xFormItem('NO. HP', cInput('no_hp'))}
                   	    ${xFormItem('NO. FAKTUR', cInput('no_faktur'))}
                   	</table>
    	        </form> 
    	    </div>
    	`, 
    	onClose:function(){
    	    
    	},
   	});
	const dlg = $(tagId+'-dlg');

	xTextbox('no_polisi', {readonly:true, prompt:'BH 1234 XX', width:120, });
	xTextbox('tg_daftar', {readonly:true, required:false, width:150, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });

	xNumberbox('no_urut_dft', {readonly:opts.formReadonly, required:opts.formRequired, width:150, maxlength:5, });
	xTextbox('kd_pokja', {readonly:opts.formReadonly, required:false,  width:150, uppercase:true, maxlength:5, });

	var kmReadonly = opts.formReadonly;
	var kmRequired = opts.formRequired;
	if(opts.regStatus == 'DAFTAR_BARU'){
		kmReadonly = true;
		kmRequired = true;
	}

	xTextbox('kd_mohon', {
    	readonly:kmReadonly, required:kmRequired, width:300, uppercase:true, maxlength:30, 
    	prompt:'Pisahkan dengan koma (,) ex. 1, 42',  
    	find:true, findPanel: function(){
    		console.log('findPanel')
    		findKodeMohon({
    			title: 'DAFTAR KODE JENIS PERMOHONAN', 
    			target: '#kd_mohon', 
    			data:{
    				mohon: opts.data.mohon, 
    			}, 
    			onSave:function(tag, text){
    				$('#kd_mohon').textbox('setValue', text);
    				$('#kd_mohon').textbox('textbox').focus();
	            },
	            onCancel:function(tag){
	            	$('#kd_mohon').textbox('textbox').focus();
	            }
    		});
    	}
    });
    xTextbox('kd_daftar', {readonly:opts.formReadonly, required:false, width:150, uppercase:true, maxlength:10, });
    xTextbox('no_daftar', {readonly:opts.formReadonly, required:opts.formRequired, width:250, uppercase:true, maxlength:30, });
    xCombobox('kd_pengurus', {readonly:opts.formReadonly, required:false, width:250, data:opts.data.pengurus, });
    
    var nmReadonly = opts.formReadonly;
	var nmRequired = opts.formRequired;
	if(opts.regStatus !== 'DAFTAR_BARU'){
		nmReadonly = true;
		nmRequired = true;
	}

   	xTextbox('nm_pemilik', {readonly:nmReadonly, required:nmRequired, uppercase:true, maxlength:60, }); 
   	xTextbox('no_ktp', {readonly:opts.formReadonly, required:opts.formRequired, width:200, maxlength:30, });
    xTextbox('no_kk', {readonly:opts.formReadonly, required:false, width:200, maxlength:30, });
    xTextbox('no_hp', {readonly:opts.formReadonly, required:opts.formRequired, width:200, maxlength:30, });
    xTextbox('no_faktur', {readonly:opts.formReadonly, required:false, width:200, maxlength:30, });

    dlgRules(tag);
    actRules(tag);
    cInputRules(tag);

    $(tagId+'-form').form('load', opts.data.form);

   	//common
   	function onSave(){
   		if(!$(tagId+'-form').form('enableValidation').form('validate')){
            return;
        }
       	var form = xFormData(tagId+'-form');
       	console.log('onSave:', form);
   		opts.onSave(tag, form);
   	}
   	function onCancel(){
   		console.log('onCancel');
   		opts.onCancel(tag);
   	}
}
function formTNKB(opts, tag){
   	var tagId = '#' + tag;

   	$(tagId+'-dlg').dialog({
    	title:opts.title, width:860, height: 510, top:5, modal:true, buttons:tagId+'-dlg-btn', closable:false, 
    	content: `
    	    <div id="${tag}-form-panel" class="easyui-panel" style="padding:2px; " data-options="fit:true, border:false">
    	        <form id="${tag}-form" method="post" enctype="multipart/form-data" class="x-form">
    	       	<table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
                  	    <tr>
                  	        <td class="csm-form-title" style="width:120px; ">NO. POLISI</td>
                  	        <td class="csm-form-input" style="width:260px; ">${cInput('no_polisi')} / ${cInput('nopol_lama')}</td>
                  	        <td class="csm-form-title" style="width:100px; ">TGL. / NO. PENDAFTARAN</td>
                  	        <td class="csm-form-input">${cInput('tg_daftar')} / ${cInput('no_daftar')}</td>
                  	    </tr>
                  	    <tr>
                  	        <td class="csm-form-title" >NAMA PEMILIK</td>
                  	        <td class="csm-form-input" colspan="3">${cInput('nm_pemilik')} / ${cInput('gelar_depan') + ':' + cInput('gelar_belakang')}</td>
                  	    </tr>
                  	    <tr>
                  	        <td class="csm-form-title" >ALAMAT</td>
                  	        <td class="csm-form-input" colspan="3">${cInput('al_pemilik')}</td>
                  	    </tr>
                  	    <tr>
                  	        <td class="csm-form-title" >KODE WILAYAH</td>
                  	        <td class="csm-form-input">${cInput('kd_wilayah')}</td>
                  	        <td class="csm-form-title" >KEC</td>
                  	        <td class="csm-form-input">${cInput('kd_kec')}</td>
                  	    </tr>
                  	    <tr>
                  	        <td class="csm-form-title" >NO. IDENTITAS</td>
                  	        <td class="csm-form-input">${cInput('no_ktp')}</td>
                  	        <td class="csm-form-title" >NO. KK</td>
                  	        <td class="csm-form-input">${cInput('no_kk')}</td>
                  	    </tr>
                  	</table>
                  	<table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
                  	    <tr>
                  	        <td class="csm-form-title" style="width:120px; ">KODE PEMILIK</td>
                  	        <td class="csm-form-input" style="width:380px; ">${cInput('kd_jen_milik')}</td>
                  	        <td class="csm-form-title" style="width:100px; ">PEMILIKAN KE</td>
                  	        <td class="csm-form-input">${cInput('milik_ke')}</td>
                  	    </tr>
                  	</table>
                  	<table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
                  	    <tr>
                  	        <td class="csm-form-title" style="width:120px; ">KODE FUNGSI</td>
                  	        <td class="csm-form-input" style="width:260px; ">${cInput('kd_fungsi')}</td>
                  	        <td class="csm-form-title" style="width:100px; ">TGL. FAKTUR</td>
                  	        <td class="csm-form-input" style="width:110px; ">${cInput('tg_faktur')}</td>
                  	        <td class="csm-form-title" style="width:100px; ">NO. BPKB</td>
                  	        <td class="csm-form-input">${cInput('no_bpkb')}</td>
                  	    </tr>
                  	</table>
                  	<table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
                  	    <tr>
                  	        <td class="csm-form-title" style="width:120px; ">KODE KELOMPOK</td>
                  	        <td class="csm-form-input" style="width:260px; ">${cInput('kd_jenis_kb')}</td>
                  	        <td class="csm-form-title" style="width:100px; ">KODE MEREK</td>
                  	        <td class="csm-form-input">${cInput('kd_merek_kb')}</td>
                  	    </tr>
                  	    <tr>
                  	        <td class="csm-form-title" >MEREK / TIPE</td>
                  	        <td class="csm-form-input" colspan="3">${cInput('nm_merek_kb')} / ${cInput('nm_model_kb')}</td>
                  	    </tr>
                  	    <tr>
                  	        <td class="csm-form-title" >JENIS</td>
                  	        <td class="csm-form-input">${cInput('nm_jenis_kb')}</td>
                  	        <td class="csm-form-title" >SEAT</td>
                  	        <td class="csm-form-input">${cInput('jumlah_org')}</td>
                  	    </tr>
                  	</table>
                  	<table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
                  	    <tr>
                  	        <td class="csm-form-title" style="width:120px; ">TAHUN BUATAN</td>
                  	        <td class="csm-form-input" style="width:90px; ">${cInput('th_buatan')}</td>
                  	        <td class="csm-form-title" style="width:120px; ">TAHUN RAKITAN</td>
                  	        <td class="csm-form-input" style="width:90px; ">${cInput('th_rakitan')}</td>
                  	        <td class="csm-form-title" style="width:120px; ">SILINDER/HP/CC</td>
                  	        <td class="csm-form-input">${cInput('jumlah_cc')} cc</td>
                  	    </tr>
                  	</table>
                  	<table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
                  	    <tr>
                  	        <td class="csm-form-title" style="width:120px; ">NO. RANGKA</td>
                  	        <td class="csm-form-input" style="width:260px; ">${cInput('no_chasis')}</td>
                  	        <td class="csm-form-title" style="width:130px; ">NO. MESIN</td>
                  	        <td class="csm-form-input">${cInput('no_mesin')}</td>
                  	    </tr>
                  	    <tr>
                  	        <td class="csm-form-title" >KODE WARNA PLAT</td>
                  	        <td class="csm-form-input">${cInput('kd_plat')}</td>
                  	        <td class="csm-form-title" >KODE BBM</td>
                  	        <td class="csm-form-input">${cInput('kd_bbm')}</td>
                  	    </tr>
                  	    <tr>
                  	        <td class="csm-form-title" >WARNA</td>
                  	        <td class="csm-form-input" colspan="3">${cInput('warna_kb')}</td>
                  	    </tr>
                  	</table>
                  	<table style="width:100%; table-layout:fixed; border-collapse: separate; border-spacing: 1px; ">
                  	    <tr>
                  	        <td class="csm-form-title" style="width:120px; ">TGL. AKHIR STNK</td>
                  	        <td class="csm-form-input" style="width:110px; ">${cInput('tg_akhir_stnk')}</td>
                  	        <td class="csm-form-title" style="width:140px; ">BAYAR SEBELUMNYA</td>
                  	        <td class="csm-form-input">${cInput('tg_bayar')}</td>
                  	    </tr>
                  	    <tr>
                  	        <td class="csm-form-title" >TGL. AKHIR PKB</td>
                  	        <td class="csm-form-input">${cInput('tg_akhir_pkb')}</td>
                  	        <td class="csm-form-title" >TGL. AKHIR SWDKLLJ</td>
                  	        <td class="csm-form-input">${cInput('tg_akhir_jr')}</td>
                  	    </tr>
                  	</table>
    	        </form> 
    	    </div>
    	`, 
    	onClose:function(){
    	    
    	},
   	});
	const dlg = $(tagId+'-dlg');

	xTextbox('no_polisi', {readonly:true, prompt:'BH 1234 XX', width:120, });
	xTextbox('nopol_lama', {readonly:opts.formReadonly, required:false,  width:120, uppercase:true, maxlength:12, }); 

	xTextbox('tg_daftar', {readonly:true, required:false, width:90, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
	xTextbox('no_daftar', {readonly:true, required:false,  width:200, uppercase:true, maxlength:30, });

	xTextbox('nm_pemilik', {readonly:opts.formReadonly, required:opts.formRequired, width:450, uppercase:true, maxlength:60, }); 
   	xTextbox('gelar_depan', {readonly:opts.formReadonly, required:false, width:110, prompt:'Gelar Depan', maxlength:15, }); 
   	xTextbox('gelar_belakang', {readonly:opts.formReadonly, required:false, width:120, prompt:'Gelar Belakang', maxlength:15, });
    xTextbox('al_pemilik', {readonly:opts.formReadonly, required:opts.formRequired, width:700, uppercase:true, maxlength:80, });
    xCombobox('kd_wilayah', {
        readonly:opts.formReadonly, required:opts.formRequired, data:opts.data.wilayah, width:250, 
        onChange:function(v, o){
            $('#kd_kec').combobox('clear');
            if(!xIsEmpty(v)){
                var d = opts.data.kec.filter(function(r, i){
                    return r.grup.toLowerCase().indexOf(v.toLowerCase()) > -1;
                });
                $('#kd_kec').combobox('loadData', d);
            }
        }, 
    });
    xCombobox('kd_kec', {readonly:opts.formReadonly, required:opts.formRequired, width:250,});
    xTextbox('no_ktp', {readonly:opts.formReadonly, required:opts.formRequired, width:250, maxlength:30, });
    xTextbox('no_kk', {readonly:opts.formReadonly, required:false, width:250, maxlength:30, });

    xCombobox('kd_jen_milik', {readonly:opts.formReadonly, required:opts.formRequired, width:370, data:opts.data.jen_milik, });
    xNumberspinner('milik_ke', {readonly:opts.formReadonly, required:opts.formRequired, width:80, min:1, maxlength:2, });
    xCombobox('kd_fungsi', {readonly:opts.formReadonly, required:opts.formRequired, data:opts.data.fungsikb, width: 250, });

    xTextbox('tg_faktur', {readonly:opts.formReadonly, required:opts.formRequired, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
    xTextbox('no_bpkb', {readonly:opts.formReadonly, required:opts.formRequired, width:150, maxlength:20, });

    xCombobox('kd_jenis_kb', {readonly:opts.formReadonly, required:opts.formRequired, width:200, data:opts.data.jeniskb, });
    xTextbox('kd_merek_kb', {
    	readonly:opts.formReadonly, required:opts.formRequired,  width:200, uppercase:true, maxlength:15, 
    	find:true, findPanel: function(){
    		console.log('findPanel')
    		findKodeMerek({
    			title: 'CARI MEREK KENDARAAN', 
    			target: '#kd_merek_kb', 
    			onSave:function(tag, slc){
    				$('#kd_merek_kb').textbox('setValue', slc.kd_merek_kb);
    				$('#nm_merek_kb').textbox('setValue', slc.nm_merek_kb);
    				$('#nm_model_kb').textbox('setValue', slc.nm_model_kb);
    				$('#nm_jenis_kb').textbox('setValue', slc.nm_jenis_kb);
    				$('#kd_merek_kb').textbox('textbox').focus();
	            },
	            onCancel:function(tag){
	            	$('#kd_merek_kb').textbox('textbox').focus();
	            }
    		});
    	}
    });
   	xTextbox('nm_merek_kb', {readonly:opts.formReadonly, required:opts.formRequired,  width:250, uppercase:true, maxlength:30, });
   	xTextbox('nm_model_kb', {readonly:opts.formReadonly, required:opts.formRequired,  width:400, uppercase:true, maxlength:80, });
   	xTextbox('nm_jenis_kb', {readonly:opts.formReadonly, required:opts.formRequired,  width:250, uppercase:true, maxlength:40, });
   	xNumberspinner('jumlah_org', {readonly:opts.formReadonly, required:opts.formRequired, width:80, min:0, maxlength:2, });

   	xNumberbox('th_buatan', {readonly:opts.formReadonly, required:opts.formRequired, width:80, min:0, maxlength:4, });
   	xNumberbox('th_rakitan', {readonly:opts.formReadonly, required:opts.formRequired, width:80, min:0, maxlength:4, });
   	xNumberbox('jumlah_cc', {readonly:opts.formReadonly, required:opts.formRequired, width:80, min:0, maxlength:6, });

   	xTextbox('no_chasis', {readonly:opts.formReadonly, required:opts.formRequired,  width:250, uppercase:true, maxlength:30, });
   	xTextbox('no_mesin', {readonly:opts.formReadonly, required:opts.formRequired,  width:250, uppercase:true, maxlength:30, });

   	xCombobox('kd_plat', {readonly:opts.formReadonly, required:opts.formRequired, width:250, data:opts.data.plat, });
   	xCombobox('kd_bbm', {readonly:opts.formReadonly, required:opts.formRequired, width:250, data:opts.data.bbm, });
   	xTextbox('warna_kb', {readonly:opts.formReadonly, required:opts.formRequired,  width:250, uppercase:true, maxlength:40, });

   	xTextbox('tg_akhir_stnk', {readonly:opts.formReadonly, required:false, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
   	xTextbox('tg_bayar', {readonly:opts.formReadonly, required:false, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
   	xTextbox('tg_akhir_pkb', {readonly:opts.formReadonly, required:false, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });
   	xTextbox('tg_akhir_jr', {readonly:opts.formReadonly, required:false, width:100, prompt:'dd/mm/yyyyy', datetext:true, maxlength:10, });

    if(opts.formReadonly == false){
    	dlgRules(tag);
	    actRules(tag);
	    cInputRules(tag);
    }
    
    $(tagId+'-form').form('load', opts.data.form);
}
function formTrnkb(opts){
	var tag = 'formTrnkb';
   	var tagId = '#' + tag; 
   	
   	appendDlg(tag);

   	xLinkbutton(tagId+'-save', {text:'Simpan', iconCls:'fa fa-check', plain:false, onClick:onSave, });
   	xLinkbutton(tagId+'-cancel', {text:'Batal', iconCls:'', plain:false, onClick:onCancel, });

   	formTNKB(opts, tag);
    
   	//common
   	function onSave(){
   		if(!$(tagId+'-form').form('enableValidation').form('validate')){
            return;
        }
       	var form = xFormData(tagId+'-form');
       	console.log('onSave:', form);
   		opts.onSave(tag, form);
   	}
   	function onCancel(){
   		console.log('onCancel');
   		opts.onCancel(tag)
   	}
}
function formTrnkbAct(opts){
	var tag = 'formTrnkbAct';
   	var tagId = '#' + tag; 
   	
   	appendDlg(tag);

   	xLinkbutton(tagId+'-cancel', {});

   	formTNKB(opts, tag);

   	//common
   	opts.onActions(tag);
}

function formNopol(opts){
    var tag = 'formNopol';
    var tagId = '#' + tag; 

   	if($('body').find(tagId+'-dlg').length == 0){
   	    $('body').append(`
   	        <div id="${tag}-dlg" style="padding: 20px; text-align: center; "></div>
   	    `);
   	}
   	$(tagId+'-dlg').dialog({
   	    title:'Enter Nomor Kendaraan', width:300, height: 150, top:50, closable:false, 
   	    content: `
   	        <form id="${tag}-form" method="post" enctype="multipart/form-data" class="csm-form">
   	            <div>
   	                <input id="nopol_kode" name="kode" type="text" style="text-align:center; "> 
   	                <input id="nopol" name="no" type="text" style="text-align:center; "> 
   	                <input id="nopol_seri" name="seri" type="text" style="text-align:center; ">
   	            </div>
   	            <div>
   	                <a id="${tag}-cari" href="javascript:void(0)">Cari</a>
   	            </div>
   	        </form>
   	    `
   	});

   	xTextbox('nopol_kode', {
   	    readonly:true, value:'BH', width:50, height:30, 
   	});
   	xNumberbox('nopol', {
   	    required:true, width:100, height:30, prompt:'No Polisi', value: opts.nopol, 
   	    inputEvents: $.extend({}, $.fn['numberbox'].defaults.inputEvents, {
   	        keydown: function(e){
   	            if (e.keyCode == 13 || e.keyCode == 27){   
   	                if(!$(tagId+'-form').form('enableValidation').form('validate')){
   	                    return;
   	                }
   	                $('#nopol_seri').textbox('textbox').focus();
   	            }
   	        }
   	    }), 
   	});
   	$('#nopol').numberbox('textbox').attr('maxlength', '4');

   	xTextbox('nopol_seri', {
   	    required:false, width:50, height:30, prompt:'Seri', value: opts.seri, 
   	    inputEvents: $.extend({}, $.fn['textbox'].defaults.inputEvents, {
   	        keyup: function(e){
   	            this.value = this.value.toUpperCase();
   	        }, 
   	        keydown: function(e){
   	            if (e.keyCode == 13 || e.keyCode == 27){   
   	                if(!$(tagId+'-form').form('enableValidation').form('validate')){
   	                    return;
   	                }
   	                $(tagId+'-cari').focus();
   	            }
   	        }
   	    }), 
   	});
   	$('#nopol_seri').textbox('textbox').attr('maxlength', '3');

    $(tagId+'-cari').linkbutton({
        width: 200, onClick:function(){
            if(!$(tagId+'-form').form('enableValidation').form('validate')){
                return;
            }
            var form = xFormData(tagId+'-form');
            xPost(xURL('csm/pendaftaran/nopol'), form, 'Mencari data...', function(r){
                xInputBindIconsClear();
                opts.onResult(r);
            });
        }
    });

    $('#nopol').numberbox('textbox').focus();
}
