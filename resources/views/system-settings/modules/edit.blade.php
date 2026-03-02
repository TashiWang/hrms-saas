@extends('layouts.app')
@section('page-title', 'Edit Module & Sub-Modules')

@section('content')
<form action="{{ url('system-setting/modules/' . $module->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-xxl-4 col-lg-5">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Main Module Details</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Module Name <span class="text-danger">*</span></label>
                        <input type="text" name="main_module_name" class="form-control"
                            value="{{ old('main_module_name', $module->name) }}" placeholder="Enter module name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Module Icon <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i id="iconPreview" class="{{ old('module_icon', $module->icon) }} fs-18" 
                                   style="color: {{ old('module_icon_color', $module->icon_color ?? '#405189') }};"></i>
                            </span>
                            <input type="text" name="module_icon" id="module_icon" class="form-control"
                                value="{{ old('module_icon', $module->icon) }}" placeholder="ri-dashboard-line" required>
                        </div>
                        <small class="text-muted">Use <a href="https://remixicon.com/" target="_blank">Remix Icons</a> (e.g., ri-settings-line)</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Icon Theme Color</label>
                        <input type="color" name="module_icon_color" id="module_icon_color"
                            class="form-control form-control-color w-100"
                            value="{{ old('module_icon_color', $module->icon_color ?? '#405189') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Display Priority <span class="text-danger">*</span></label>
                        <div class="input-step full-width">
                            <button type="button" class="minus">–</button>
                            <input type="number" name="module_display_order" class="product-quantity" 
                                value="{{ old('module_display_order', $module->display_order) }}" min="0" max="100" required>
                            <button type="button" class="plus">+</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-8 col-lg-7">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Configure Sub-Modules</h4>
                    <div class="flex-shrink-0">
                        <button type="button" class="btn btn-soft-info btn-sm add-table-row">
                            <i class="ri-add-line align-middle"></i> Add Row
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="sub-module-table" class="table table-nowrap align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" style="width: 50px;">#</th>
                                    <th scope="col">Sub Module Name</th>
                                    <th scope="col">Route Path</th>
                                    <th scope="col" style="width: 100px;">Order</th>
                                    <th scope="col" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($module->systemSubMenus as $subModule)
                                    <tr>
                                        <td class="text-center fw-medium">{{ $loop->iteration }}</td>
                                        <td>
                                            <input type="hidden" name="submodules[AAAA{{ $subModule->id }}][sub_module_id]" value="{{ $subModule->id }}">
                                            <input type="text" name="submodules[AAAA{{ $subModule->id }}][sub_module_name]"
                                                class="form-control form-control-sm" value="{{ $subModule->name }}" placeholder="Sub-module name" required>
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text">/</span>
                                                <input type="text" name="submodules[AAAA{{ $subModule->id }}][route]"
                                                    class="form-control" value="{{ $subModule->route }}" placeholder="url-path" required>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="number" name="submodules[AAAA{{ $subModule->id }}][display_order]"
                                                class="form-control form-control-sm text-center" value="{{ $subModule->display_order }}" required>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-soft-danger btn-sm remove-row-btn">
                                                <i class="ri-delete-bin-fill"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-light-subtle">
                    <div class="hstack gap-2 justify-content-end">
                        <a href="{{ url('system-setting/modules') }}" class="btn btn-ghost-danger">Cancel</a>
                        <button type="submit" class="btn btn-primary btn-label">
                            <i class="ri-save-line label-icon align-middle fs-16 me-2"></i> Save Module Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Live Icon Preview
    const iconInput = document.getElementById('module_icon');
    const colorInput = document.getElementById('module_icon_color');
    const preview = document.getElementById('iconPreview');

    function updatePreview() {
        let iconClass = iconInput.value.trim();
        preview.className = iconClass + ' fs-18';
        preview.style.color = colorInput.value;
    }

    iconInput.addEventListener('input', updatePreview);
    colorInput.addEventListener('input', updatePreview);

    // Row Management (Simplified Example)
    $(document).on('click', '.add-table-row', function() {
        let timestamp = Date.now();
        let newRow = `
            <tr>
                <td class="text-center fw-medium text-muted">New</td>
                <td>
                    <input type="text" name="submodules[NEW_${timestamp}][sub_module_name]" class="form-control form-control-sm" required>
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">/</span>
                        <input type="text" name="submodules[NEW_${timestamp}][route]" class="form-control" required>
                    </div>
                </td>
                <td>
                    <input type="number" name="submodules[NEW_${timestamp}][display_order]" class="form-control form-control-sm text-center" value="0">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-soft-danger btn-sm remove-row-btn"><i class="ri-delete-bin-fill"></i></button>
                </td>
            </tr>`;
        $('#sub-module-table tbody').append(newRow);
    });

    $(document).on('click', '.remove-row-btn', function() {
        $(this).closest('tr').fadeOut(300, function() { $(this).remove(); });
    });
</script>
@endpush