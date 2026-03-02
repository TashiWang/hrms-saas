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
                            value="{{ old('main_module_name', $module->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Module Icon <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i id="iconPreview" class="{{ trim($module->icon) }} fs-18" 
                                   style="color: {{ $module->icon_color ?? '#405189' }};"></i>
                            </span>
                            <input type="text" name="module_icon" id="module_icon" class="form-control"
                                value="{{ trim($module->icon) }}" placeholder="ri-settings-line" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Icon Theme Color</label>
                        <input type="color" name="module_icon_color" id="module_icon_color"
                            class="form-control form-control-color w-100"
                            value="{{ $module->icon_color ?? '#405189' }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Display Priority</label>
                        <input type="number" name="module_display_order" class="form-control" 
                               value="{{ $module->display_order }}" min="0" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-8 col-lg-7">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Configure Sub-Modules</h4>
                    <div class="flex-shrink-0">
                        <button type="button" class="btn btn-primary add-table-row" data-table="my-custom-table">
                            Add New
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
                                        <td class="text-center fw-medium">
                                            <input type="hidden" class="rowIndex" value="AAAA{{ $subModule->id }}">
                                            <span class="row-number">{{ $loop->iteration }}</span>
                                        </td>
                                        <td>
                                            <input type="hidden" name="submodules[AAAA{{ $subModule->id }}][sub_module_id]" 
                                                   value="{{ $subModule->id }}" class="resetKeyForNew notclearfornew">
                                            <input type="text" name="submodules[AAAA{{ $subModule->id }}][sub_module_name]"
                                                class="form-control form-control-sm resetKeyForNew" value="{{ $subModule->name }}" placeholder="Name" required>
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text">/</span>
                                                <input type="text" name="submodules[AAAA{{ $subModule->id }}][route]"
                                                    class="form-control resetKeyForNew" value="{{ $subModule->route }}" placeholder="path" required>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="number" name="submodules[AAAA{{ $subModule->id }}][display_order]"
                                                class="form-control form-control-sm text-center resetKeyForNew" value="{{ $subModule->display_order }}" required>
                                        </td>
                                        <td class="text-center">
                                            {{-- FIX: Using delete-table-row to match your script --}}
                                            <button type="button" class="btn btn-soft-danger btn-sm delete-table-row">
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

{{-- Alert Modal for delete validation --}}
<div id="alertMessage" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <h4 class="text-danger">Warning</h4>
            <p class="alert-message mb-0"></p>
            <div class="mt-3">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection