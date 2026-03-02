@extends('layouts.app')
@section('page-title', 'System Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">System Modules</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">System</a></li>
                    <li class="breadcrumb-item active">Modules</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header border-0 align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Module Registry</h4>
                <div class="flex-shrink-0">
                    @if ($privileges->create)
                        <a href="{{ url('system-setting/modules/create')}}" class="btn btn-soft-primary btn-label waves-effect waves-light">
                            <i class="ri-add-line label-icon align-middle fs-16 me-2"></i> Add New Module
                        </a>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <table id="module-registry-table" class="table table-bordered dt-responsive nowrap table-striped align-middle datatable-buttons" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="width: 10px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="checkAll">
                                </div>
                            </th>
                            <th>Module Details</th>
                            <th class="text-center">Order</th>
                            <th class="text-center">Visibility</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($modules as $module)
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="chk_child" value="{{ $module->id }}">
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-2">
                                        <div class="avatar-xs bg-light rounded p-1">
                                            <i class="{{ trim($module->icon) }} fs-17" 
                                            style="color: {{ $module->icon_color ?? '#405189' }}"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fs-14 mb-0">{{ $module->name }}</h6>
                                        <small class="text-muted text-uppercase fw-bold" style="font-size: 10px;">{{ Str::slug($module->name) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info-subtle text-info">{{ $module->display_order ?? '0' }}</span>
                            </td>
                            <td class="text-center">
                                @if(($module->visible ?? 1) == 1)
                                    <span class="text-success fs-18" title="Visible"><i class="ri-eye-line"></i></span>
                                @else
                                    <span class="text-danger fs-18" title="Hidden"><i class="ri-eye-off-line"></i></span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ri-more-fill align-middle"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-lg">
                                        <li><a href="#!" class="dropdown-item"><i class="ri-eye-fill align-bottom me-2 text-muted"></i> View</a></li>
                                        @if ($privileges->edit)
                                            <li><a href="{{ url('system-setting/modules/' . $module->id . '/edit') }}" class="dropdown-item"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit</a></li>
                                        @endif
                                        @if ($privileges->delete)
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a href="javascript:void(0);" class="dropdown-item text-danger remove-item-btn" data-bs-toggle="modal" data-bs-target="#deleteRecordModal">
                                                    <i class="ri-delete-bin-fill align-bottom me-2"></i> Delete
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('layouts.includes.delete-modal')
@endsection