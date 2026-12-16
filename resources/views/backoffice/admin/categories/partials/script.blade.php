<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
$(function () {
    const fetchUrl = '{{ $fetchUrl }}';
    const defaultTreeOptions = @json($treeOptions ?? []);

    // Custom renderer for Category Tree Select2 options to display the exact FontAwesome tree elbow icon
    function formatCategoryTreeOption(item) {
        if (!item.id) {
            return item.text;
        }
        const text = item.text || '';
        if (text.indexOf('↳') !== -1) {
            const parts = text.split('↳');
            const prefix = parts[0] || '';
            const label = parts.slice(1).join('↳').trim();
            return $(
                '<span>' +
                    prefix +
                    '<i class="fas fa-level-up-alt fa-rotate-90 text-muted mr-1" style="font-size: 0.85em;"></i> ' +
                    label +
                '</span>'
            );
        }
        return item.text;
    }

    function formatCategoryTreeSelection(item) {
        if (!item.id) {
            return item.text;
        }
        const text = item.text || '';
        if (text.indexOf('↳') !== -1) {
            const parts = text.split('↳');
            const label = parts.slice(1).join('↳').trim().split(' (')[0];
            return $(
                '<span><i class="fas fa-level-up-alt fa-rotate-90 text-muted mr-1" style="font-size: 0.85em;"></i> ' + label + '</span>'
            );
        }
        return item.text;
    }

    // Initialize Category Tree Select2 Filter on Index
    if ($('#category-tree-filter').length) {
        $('#category-tree-filter').select2({
            width: '100%',
            allowClear: true,
            placeholder: 'All Categories (Tree View)',
            templateResult: formatCategoryTreeOption,
            templateSelection: formatCategoryTreeSelection
        }).on('change', function () {
            reloadTable();
        });
    }

    // Initialize Parent Category Select2 in Modal
    if ($('#cat-parent-id').length) {
        $('#cat-parent-id').select2({
            dropdownParent: $('#categoryFormModal'),
            width: '100%',
            allowClear: true,
            placeholder: 'None (Top Level / Root Category)',
            templateResult: formatCategoryTreeOption,
            templateSelection: formatCategoryTreeSelection
        });
    }

    $('#categoryFormModal').on('hidden.bs.modal', function () {
        $('#cat-parent-id').select2('close');
    });

    // Initialize Drag & Drop Sortable
    function initDragDropSortable() {
        if ($('#sortableCategoryBody').length) {
            $('#sortableCategoryBody').sortable({
                handle: '.drag-handle',
                items: '.sortable-row',
                placeholder: 'ui-state-highlight bg-light',
                update: function () {
                    const orderPayload = [];
                    $('#sortableCategoryBody tr.sortable-row').each(function (index) {
                        const id = $(this).data('id');
                        const newOrder = index + 1;
                        $(this).find('.order-index').text(newOrder);
                        orderPayload.push({ id: id, sort_order: newOrder });
                    });

                    // AJAX call to persist sort order
                    $.ajax({
                        url: '{{ route("admin.categories.reorder") }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            orders: orderPayload
                        },
                        dataType: 'json',
                        success: function (res) {
                            if (res.success) {
                                showAlert('Order sequence updated successfully.', 'success');
                            }
                        },
                        error: function () {
                            showAlert('Failed to update sort order.', 'error');
                        }
                    });
                }
            });
        }
    }

    initDragDropSortable();

    // Reload Table via AJAX
    function reloadTable(url = fetchUrl) {
        $('#tableOverlay').removeClass('d-none');
        const formData = $('#filterForm').serialize();

        $.ajax({
            url: url,
            method: 'GET',
            data: formData,
            dataType: 'json',
            success: function (res) {
                $('#tableContainer').html(res.html);
                $('#paginationContainer').html(res.pagination);
                initDragDropSortable();
            },
            error: function () {
                showAlert('Failed to refresh categories table.', 'error');
            },
            complete: function () {
                $('#tableOverlay').addClass('d-none');
            }
        });
    }

    // Debounced Live Search & Filter
    let searchTimeout = null;
    $('#category-search').on('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => { reloadTable(); }, 400);
    });

    $('#category-status-filter').on('change', function () {
        reloadTable();
    });

    $('#btnResetFilter').on('click', function () {
        $('#filterForm')[0].reset();
        $('#category-tree-filter').val('').trigger('change.select2');
        $('#category-status-filter').val('');
        $('#category-search').val('');
        reloadTable();
    });

    // Pagination Click Intercept
    $(document).on('click', '#paginationContainer a.page-link', function (e) {
        e.preventDefault();
        const pageUrl = $(this).attr('href');
        if (pageUrl) {
            reloadTable(pageUrl);
        }
    });

    // Check All Checkbox
    $(document).on('change', '[data-select-all]', function () {
        const target = $(this).data('selectAll');
        $(`${target} [data-row-checkbox]`).prop('checked', $(this).is(':checked'));
    });

    // Clear Errors & Reset Previews
    function clearFormErrors(resetMedia = false) {
        $('.invalid-feedback').text('');
        $('.form-control, .custom-select').removeClass('is-invalid');
        if (resetMedia) window.mediaPicker?.reset('#categoryAjaxForm');
        $('#categoryTab a:first').tab('show');
    }

    // Open Create Modal
    $('#btnCreateCategory').on('click', function (e) {
        e.preventDefault();
        clearFormErrors(true);
        $('#categoryAjaxForm')[0].reset();
        $('#categoryFormMethod').val('POST');
        $('#categoryAjaxForm').attr('action', '{{ route("admin.categories.store") }}');
        $('#categoryFormModalTitle span').text('Create Category');

        // Reset parent select with fresh default tree options
        const parentSelect = $('#cat-parent-id').empty();
        parentSelect.append('<option value="">None (Top Level / Root Category)</option>');
        defaultTreeOptions.forEach(opt => {
            parentSelect.append(`<option value="${opt.id}">${opt.indent}${opt.name}</option>`);
        });
        parentSelect.val('').trigger('change.select2');

        $('#categoryFormModal').modal('show');
    });

    // Open Edit Modal via AJAX
    $(document).on('click', '.btn-edit-category', function (e) {
        e.preventDefault();
        const catId = $(this).data('id');
        clearFormErrors(true);

        $.ajax({
            url: `/admin/categories/${catId}/edit`,
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    const c = res.category;
                    $('#categoryAjaxForm')[0].reset();
                    $('#categoryFormMethod').val('PUT');
                    $('#categoryAjaxForm').attr('action', `/admin/categories/${catId}`);
                    $('#categoryFormModalTitle span').text('Update Category: ' + c.name);

                    // General
                    $('#cat-name').val(c.name);
                    $('#cat-slug').val(c.slug);
                    $('#cat-status').val(c.status);
                    $('#cat-sort-order').val(c.sort_order);
                    $('#cat-description').val(c.description);

                    if (Array.isArray(c.tree_options)) {
                        const parentSelect = $('#cat-parent-id').empty();
                        parentSelect.append('<option value="">None (Top Level / Root Category)</option>');
                        c.tree_options.forEach(opt => {
                            const disabledAttr = opt.disabled ? ' disabled' : '';
                            const selectedAttr = (c.parent_id && Number(c.parent_id) === Number(opt.id)) ? ' selected' : '';
                            const note = opt.disabled ? (opt.disabled_reason ? ` (${opt.disabled_reason})` : ' (Disabled)') : '';
                            parentSelect.append(`<option value="${opt.id}"${disabledAttr}${selectedAttr}>${opt.indent}${opt.name}${note}</option>`);
                        });
                        parentSelect.val(c.parent_id || '').trigger('change.select2');
                    } else {
                        $('#cat-parent-id').val(c.parent_id || '').trigger('change.select2');
                    }

                    window.mediaPicker?.setPreview('cat-image', c.image_url || null, c.image_media_name || '');

                    // SEO
                    $('#seo-meta-title').val(c.meta_title);
                    $('#seo-meta-description').val(c.meta_description);
                    $('#seo-meta-keywords').val(c.meta_keywords);
                    $('#seo-canonical-url').val(c.canonical_url);

                    // OG
                    $('#seo-og-title').val(c.og_title);
                    $('#seo-og-description').val(c.og_description);
                    window.mediaPicker?.setPreview('seo-og-image', c.og_image_url || null, c.og_image_media_name || '');

                    // Twitter
                    $('#seo-twitter-title').val(c.twitter_title);
                    $('#seo-twitter-description').val(c.twitter_description);
                    window.mediaPicker?.setPreview('seo-twitter-image', c.twitter_image_url || null, c.twitter_image_media_name || '');

                    $('#categoryFormModal').modal('show');
                }
            },
            error: function () {
                showAlert('Failed to retrieve category details.', 'error');
            }
        });
    });

    // Submit Create/Edit Form via AJAX with FormData
    $('#categoryAjaxForm').on('submit', function (e) {
        e.preventDefault();
        clearFormErrors(false);

        const form = $(this);
        const submitBtn = $('#btnSubmitCategoryForm');
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Saving...');

        const formData = new FormData(this);

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    $('#categoryFormModal').modal('hide');
                    showAlert(res.message, 'success');

                    if (res.tree_options && Array.isArray(res.tree_options)) {
                        defaultTreeOptions.length = 0;
                        res.tree_options.forEach(opt => defaultTreeOptions.push(opt));

                        const currentFilterVal = $('#category-tree-filter').val();
                        const filterSelect = $('#category-tree-filter').empty();
                        filterSelect.append('<option value="">All Categories (Tree View)</option>');
                        res.tree_options.forEach(opt => {
                            filterSelect.append(`<option value="${opt.id}">${opt.indent}${opt.name}</option>`);
                        });
                        filterSelect.val(currentFilterVal).trigger('change.select2');
                    }

                    reloadTable();
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, messages) {
                        const cleanKey = key.replace('.', '_');
                        $(`#err-${cleanKey}`).text(messages[0]);
                        $(`[name="${key}"]`).addClass('is-invalid');
                    });
                } else {
                    showAlert(xhr.responseJSON?.message || 'Something went wrong.', 'error');
                }
            },
            complete: function () {
                submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Save Category');
            }
        });
    });

    // View Category Details via AJAX
    $(document).on('click', '.btn-view-category', function (e) {
        e.preventDefault();
        const catId = $(this).data('id');

        $.ajax({
            url: `/admin/categories/${catId}`,
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    const c = res.category;
                    $('#showCatName').text(c.name);
                    $('#showCatSlug').text('Slug: ' + c.slug);
                    $('#showCatSort').text(c.sort_order);
                    $('#showCatStatus').html(`<span class="badge badge-${c.status === 'Active' ? 'success' : 'secondary'}">${c.status}</span>`);

                    if (c.image) {
                        $('#showCatImg').attr('src', c.image);
                        $('#showCatImgWrapper').removeClass('d-none');
                    } else {
                        $('#showCatImgWrapper').addClass('d-none');
                    }

                    // SEO Details
                    $('#showSeoTitle').text(c.seo.meta_title);
                    $('#showSeoCanonical').text(c.seo.canonical_url);
                    $('#showSeoDesc').text(c.seo.meta_description);
                    $('#showSeoKeywords').text(c.seo.meta_keywords);

                    // OG
                    $('#showOgTitle').text(c.seo.og_title);
                    $('#showOgDesc').text(c.seo.og_description);
                    if (c.seo.og_image) {
                        $('#showOgImage').attr('src', c.seo.og_image).removeClass('d-none');
                    } else {
                        $('#showOgImage').addClass('d-none');
                    }

                    // Twitter
                    $('#showTwitterTitle').text(c.seo.twitter_title);
                    $('#showTwitterDesc').text(c.seo.twitter_description);
                    if (c.seo.twitter_image) {
                        $('#showTwitterImage').attr('src', c.seo.twitter_image).removeClass('d-none');
                    } else {
                        $('#showTwitterImage').addClass('d-none');
                    }

                    $('#categoryShowModal').modal('show');
                }
            },
            error: function () {
                showAlert('Could not load category details.', 'error');
            }
        });
    });

    // Delete, restore and permanent-delete confirmations via SweetAlert2.
    function executeAction(action) {
        $.ajax({
            url: action.url,
            method: action.method,
            data: action.data,
            dataType: 'json',
            success: function (res) {
                showAlert(res.message, 'success');
                reloadTable();
            },
            error: function (xhr) {
                showAlert(xhr.responseJSON?.message || 'Operation failed.', 'error');
            }
        });
    }

    $(document).on('click', '.btn-action', function (e) {
        e.preventDefault();
        const btn = $(this);
        const action = {
            url: btn.data('url'),
            method: btn.data('method'),
            data: { _token: '{{ csrf_token() }}' }
        };

        const confirm = function () {
            executeAction(action);
        };

        if (!window.Swal || typeof window.Swal.fire !== 'function') {
            confirm();
            return;
        }

        window.Swal.fire({
            title: btn.data('confirm-title') || 'Are you sure?',
            text: btn.data('confirm-text') || 'This action cannot be undone.',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Yes, continue',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (result.value) confirm();
        });
    });

    // Bulk Actions via AJAX
    $('#bulkActionForm').on('submit', function (e) {
        e.preventDefault();
        const action = $(this).find('[name="action"]').val();
        const selected = $('[data-row-checkbox]:checked').map(function () {
            return $(this).val();
        }).get();

        if (!action || selected.length === 0) {
            showAlert('Please select at least one category and choose a bulk action.', 'error');
            return;
        }

        const labels = {
            'delete': 'move selected categories to trash',
            'restore': 'restore selected categories',
            'force-delete': 'permanently delete selected categories'
        };

        const bulkAction = {
            url: $(this).attr('action'),
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                action: action,
                category_ids: selected
            }
        };

        const executeBulk = function () {
            executeAction(bulkAction);
        };

        if (!window.Swal || typeof window.Swal.fire !== 'function') {
            executeBulk();
            return;
        }

        window.Swal.fire({
            title: 'Confirm Bulk Action',
            text: `Are you sure you want to ${labels[action] || 'process'}?`,
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Yes, continue',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (result.value) executeBulk();
        });
    });
});
</script>