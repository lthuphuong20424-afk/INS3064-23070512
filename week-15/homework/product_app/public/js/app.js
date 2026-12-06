/* Le Thu Phuong | 23070512 | Homework 15. Progressive enhancement using jQuery. */
(function () {
    'use strict';
    function start($) {
        if (!$('#ajax-rows').length) return;
        const $rows = $('#ajax-rows'), $search = $('#search-input'), $category = $('#category-filter');
        const dialog = document.getElementById('product-dialog');
        const form = document.getElementById('product-form');
        const csrf = $('meta[name="csrf-token"]').attr('content');
        let page = Number(new URLSearchParams(location.search).get('page')) || 1;
        let timer, currentRead, generation = 0, noticeTimer, writing = false;
        function endpoint(route, params) { return 'index.php?' + $.param(Object.assign({route: route}, params || {})); }
        function api(route, options) {
            return $.ajax(Object.assign({url: endpoint(route), dataType: 'json', timeout: 15000,
                headers: {'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-Token': csrf}}, options || {}));
        }
        $(document).on('ajaxStart', function () { $('#ajax-spinner').prop('hidden', false); });
        $(document).on('ajaxStop', function () { $('#ajax-spinner').prop('hidden', true); });
        function notice(message, type) {
            clearTimeout(noticeTimer);
            $('#ajax-notice').removeClass('success error').addClass(type).text(message).prop('hidden', false);
            noticeTimer = setTimeout(() => $('#ajax-notice').prop('hidden', true), type === 'error' ? 8000 : 4200);
        }
        function failure(xhr, status) {
            if (status === 'abort') return;
            let message = xhr.responseJSON && xhr.responseJSON.message;
            if (!message) message = 'Something went wrong. Please try again.';
            if (xhr.status === 0) message = 'Connection unavailable or timed out. Check your connection and try again.';
            if (xhr.status === 401 || xhr.status === 403) message += ' Reload this page to sign in or renew your security token.';
            notice(message, 'error');
        }
        function productRow(p) {
            const id = Number(p.id);
            const detail = endpoint('/products/show', {id});
            const $thumb = $('<a>').addClass('thumb').attr('href', detail);
            // User content is assigned via text(), never interpolated into HTML.
            if (typeof p.image_url === 'string' && /^uploads\/(?:sample-\d+|[a-f0-9]{32})\.(?:jpg|png|gif)$/.test(p.image_url)) {
                $thumb.append($('<img>').attr({src: p.image_url, alt: p.name}));
            } else $thumb.append($('<span>').text('▧'));
            const $name = $('<div>').append($('<a>').addClass('product-name').attr('href',detail).text(p.name), $('<small>').text('PRD-' + String(id).padStart(4,'0')));
            const $actions = $('<div>').addClass('actions').append($('<a>').attr('href',endpoint('/products/edit',{id})).text('Edit'), $('<button type="button">').addClass('danger-link ajax-delete').attr('data-id', id).text('Delete'));
            return $('<tr>').attr('data-id',id).append(
                $('<td>').append($('<div>').addClass('product-cell').append($thumb,$name)),
                $('<td>').append($('<span>').addClass('tag').text(p.category_name || 'Uncategorized')),
                $('<td>').addClass('price').text(Number(p.price).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2})+' ₫'),
                $('<td>').addClass('muted').text(String(p.updated_at || '').slice(0,10)),
                $('<td>').append($actions));
        }
        function showPage(response) {
            if (!response || response.success !== true || !Array.isArray(response.data) || !response.pagination) { notice('Unexpected server response. Please try again.','error'); return; }
            const m = response.pagination; page = m.page;
            $('#fallback-rows').hide(); $rows.empty();
            response.data.forEach(p => $rows.append(productRow(p)));
            if (!response.data.length) $rows.append($('<tr>').append($('<td colspan="5">').append($('<div>').addClass('empty').append($('<h3>').text('No products found'), $('<p>').text('Try a different search or category.')))));
            $rows.stop(true,true).css('opacity',0.5).animate({opacity:1},180);
            $('#all-total').text(m.all_total); $('#matching-total').text(m.total); $('#count-tag').text(m.total+' items');
            $('#product-pagination > span').text('Showing '+(m.total?(page-1)*10+1:0)+'–'+Math.min(page*10,m.total)+' of '+m.total+' products');
            const $nav = $('#page-links').empty();
            function link(label,n,disabled,active) {
                if (disabled) { $nav.append($('<span>').addClass('disabled').text(label)); return; }
                const $a=$('<a>').attr({href:endpoint('/products',{q:$search.val(),category:$category.val(),page:n}),'data-page':n}).text(label);
                if(active) $a.addClass('current').attr('aria-current','page'); $nav.append($a);
            }
            link('Previous',page-1,page<=1,false);
            for(let n=1;n<=m.pages;n++) link(n,n,false,n===page);
            link('Next',page+1,page>=m.pages,false);
        }
        function invalidate() { generation++; if(currentRead) { currentRead.abort(); currentRead=null; } }
        function loadProducts() {
            clearTimeout(timer); invalidate();
            const mine=generation;
            currentRead=api('/api/products',{method:'GET',data:{search:$search.val(),category_id:$category.val(),page:page}})
                .done(r=>{ if(mine===generation) showPage(r); })
                .fail((x,s)=>{ if(mine===generation) failure(x,s); });
        }
        // Invalidate stale results immediately, then wait 300 ms after the last input.
        $search.on('input',function(){ clearTimeout(timer); invalidate(); page=1; timer=setTimeout(loadProducts,300); });
        $category.on('change',function(){ page=1; loadProducts(); });
        $('#product-filters').on('submit',function(e){ e.preventDefault(); page=1; loadProducts(); });
        $('#reset-filters').on('click',function(e){ e.preventDefault(); $search.val(''); $category.val(''); page=1; loadProducts(); });
        $('#page-links').on('click','a',function(e){ e.preventDefault(); page=Number($(this).attr('data-page') || new URL($(this).attr('href'), location.href).searchParams.get('page')) || 1; loadProducts(); });
        function errorsClear(){ $('#form-message,[data-error]').text(''); }
        function closeModal(){ if(!writing) dialog.close(); }
        if (dialog && typeof dialog.showModal === 'function') {
            $('#add-product').on('click',function(e){ e.preventDefault(); if(writing) return; form.reset(); errorsClear(); dialog.showModal(); });
            $('#close-modal,#cancel-modal').on('click',closeModal);
            $(dialog).on('cancel',function(e){ if(writing) e.preventDefault(); });
            $(form).on('submit',function(e){
                e.preventDefault(); if(writing) return; errorsClear(); writing=true;
                $(form).find('button').prop('disabled',true);
                api('/api/products',{method:'POST',data:new FormData(form),processData:false,contentType:false})
                    .done(r=>{
                        if(!r || r.success!==true || !r.data) { $('#form-message').text('Unexpected response. Check the catalog before trying again.'); return; }
                        dialog.close(); form.reset(); notice(r.message,'success');
                        // Reset filters so the new row is visible at the top of page one.
                        $search.val(''); $category.val(''); page=1; invalidate(); $rows.prepend(productRow(r.data)); loadProducts();
                    }).fail((x,s)=>{
                        const r=x.responseJSON;
                        if(r && r.errors && Object.keys(r.errors).length) {
                            $('#form-message').text(r.message || 'Validation failed.');
                            Object.keys(r.errors).forEach(k=>$(form).find('[data-error]').filter(function(){return $(this).attr('data-error')===k;}).text(r.errors[k]));
                        } else { failure(x,s); $('#form-message').text('Unable to confirm the save. Check the catalog before retrying.'); }
                    }).always(()=>{writing=false; $(form).find('button').prop('disabled',false);});
            });
        }
        $rows.on('click','.ajax-delete',function(){
            if(writing || !window.confirm('Are you sure you want to delete this product?')) return;
            const $button=$(this), $row=$button.closest('tr'), id=$button.attr('data-id'); writing=true; $button.prop('disabled',true);
            api('/api/products/'+id,{method:'DELETE'}).done(r=>{
                if(!r || r.success!==true) {notice('Unexpected server response. Please try again.','error'); return;}
                notice(r.message,'success'); invalidate(); $row.fadeOut(220,function(){ $(this).remove(); loadProducts(); });
            }).fail(failure).always(()=>{writing=false;$button.prop('disabled',false);});
        });
        api('/api/categories',{method:'GET'}).done(r=>{
            if(!r || !r.success || !Array.isArray(r.data)) {notice('Could not refresh categories. Please try again.','error');return;}
            const selected=$category.val();
            $category.empty().append($('<option>').val('').text('All categories'));
            $('#modal-category').empty().append($('<option>').val('').text('Uncategorized'));
            r.data.forEach(c=>{ $category.append($('<option>').val(c.id).text(c.name)); $('#modal-category').append($('<option>').val(c.id).text(c.name)); });
            $category.val(selected || ''); if($category.val()===null) $category.val('');
        }).fail(failure);
        loadProducts();
    }
    if(window.jQuery) start(window.jQuery);
    else { const script=document.createElement('script'); script.src='js/jquery-3.7.1.min.js'; script.onload=()=>start(window.jQuery); document.head.appendChild(script); }
}());
