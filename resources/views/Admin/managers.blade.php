@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-[#E2DDD5]">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#C59B27]"></span>
                <span class="text-[11px] font-bold tracking-wider text-[#C59B27] uppercase">Station Personnel Operations</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold font-serif-luxury text-[#181216]">Station Managers</h2>
            <p class="text-xs text-[#4B4348] mt-0.5">Regional station commanders, hub dispatch authorizations, and duty oversight</p>
        </div>
        <button type="button" onclick="openAddManagerModal()" class="btn-crimson px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm flex items-center gap-2 cursor-pointer self-start sm:self-auto">
            <i class="bi bi-person-plus-fill text-sm"></i>
            <span>Add New Manager</span>
        </button>
    </div>

    <!-- Managers Table Card -->
    <div class="admin-card overflow-hidden">
        <div class="p-5 border-b border-[#E2DDD5] bg-[#F7F5F0]/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-[#181216]">Active Station Commanders</h3>
                <p class="text-xs text-[#4B4348] mt-0.5">Showing registered managers and their assigned regional airport hubs</p>
            </div>
            <span class="badge-neutral self-start sm:self-auto">
                {{ count($managers) }} Registered Staff
            </span>
        </div>

        <div class="overflow-x-auto w-full">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="text-left">Manager Profile</th>
                        <th class="text-left">Station Hub</th>
                        <th class="text-left">Contact Number</th>
                        <th class="text-center">Duty Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($managers as $m)
                    <tr>
                        <!-- Manager Profile -->
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#2D0A1E]/10 text-[#2D0A1E] font-bold text-xs flex items-center justify-center border border-[#2D0A1E]/15">
                                    {{ strtoupper(substr($m['name'] ?? 'M', 0, 2)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-xs text-[#181216]">{{ $m['name'] }}</p>
                                    <p class="text-[11px] text-[#4B4348] font-mono">{{ $m['email'] }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- Station Hub -->
                        <td>
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-lg bg-[#C59B27]/15 text-[#8F6B12] flex items-center justify-center text-xs">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </span>
                                <div>
                                    <p class="font-bold text-xs text-[#181216]">{{ $m['hub'] ?? 'Global HQ' }}</p>
                                    <span class="text-[10px] text-[#4B4348]">Assigned Station</span>
                                </div>
                            </div>
                        </td>

                        <!-- Contact -->
                        <td>
                            <p class="text-xs font-medium text-[#181216] font-mono">{{ $m['contact'] ?: 'Not on file' }}</p>
                            <span class="text-[10px] text-[#7A7177]">Operations Phone</span>
                        </td>

                        <!-- Duty Status -->
                        <td class="text-center">
                            <form action="{{ route('admin.staff.toggle', $m['id']) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="cursor-pointer transition hover:opacity-80 outline-none" title="Click to toggle status">
                                    @if(($m['status'] ?? 'Active') === 'Active')
                                        <span class="badge-success inline-flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Active
                                        </span>
                                    @else
                                        <span class="badge-danger inline-flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Inactive
                                        </span>
                                    @endif
                                </button>
                            </form>
                        </td>

                        <!-- Actions -->
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" onclick="managePermissions({{ $m['id'] }}, '{{ addslashes($m['name']) }}', {{ !empty($m['permissions']) ? json_encode($m['permissions']) : '[]' }})" class="p-2 rounded-lg bg-[#F7F5F0] hover:bg-[#E2DDD5] text-[#181216] text-xs font-semibold transition" title="Edit Permissions">
                                    <i class="bi bi-shield-lock text-sm text-[#C59B27]"></i>
                                </button>
                                
                                <a href="{{ route('admin.editManager', $m['id']) }}" class="p-2 rounded-lg bg-[#F7F5F0] hover:bg-[#E2DDD5] text-[#181216] text-xs font-semibold transition" title="Edit Manager Details">
                                    <i class="bi bi-pencil-square text-sm"></i>
                                </a>
                                
                                <form action="{{ route('admin.deleteManager', $m['id']) }}" method="POST" class="inline" onsubmit="confirmDelete(event, this)">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-lg bg-[#FEF2F2] hover:bg-red-100 text-[#991B1B] text-xs font-semibold transition" title="Decommission Manager">
                                        <i class="bi bi-trash3 text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-xs text-[#4B4348]">
                            <i class="bi bi-people text-3xl text-[#7A7177] block mb-2"></i>
                            No station managers currently registered. Click <strong>Add New Manager</strong> to deploy personnel.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Add New Manager -->
<div id="managerModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white border border-[#E2DDD5] w-full max-w-lg rounded-2xl p-6 sm:p-7 shadow-2xl animate-fadeIn text-[#181216]">
        <div class="flex justify-between items-center pb-4 mb-5 border-b border-[#E2DDD5]">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-[#2D0A1E] text-[#D4AF37] flex items-center justify-center text-sm shadow">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-[#181216] font-serif-luxury">Assign Station Commander</h3>
                    <p class="text-[11px] text-[#4B4348]">Deploy a regional manager to an operational hub</p>
                </div>
            </div>
            <button type="button" onclick="closeAddManagerModal()" class="w-8 h-8 rounded-full bg-[#F7F5F0] hover:bg-[#E2DDD5] flex items-center justify-center text-[#4B4348] hover:text-[#181216] transition cursor-pointer">
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <form action="{{ route('admin.managers.store') }}" method="POST" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-xs font-bold text-[#181216] mb-1">Full Name *</label>
                <input type="text" name="name" required placeholder="e.g. Capt. Rajesh Malhotra" 
                       class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Official Email *</label>
                    <input type="email" name="email" required placeholder="e.g. bom.ops@flyease.com" 
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#181216] mb-1">Contact Phone</label>
                    <input type="text" name="contact" placeholder="+91 98765 43210" 
                           class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#181216] mb-1">Assigned Station Hub *</label>
                <select name="hub" required 
                        class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none cursor-pointer transition">
                    <option value="" disabled selected>-- Select Station Airport Hub --</option>
                    <option value="BOM">Chhatrapati Shivaji Maharaj International (BOM) - Mumbai</option>
                    <option value="DEL">Indira Gandhi International (DEL) - Delhi</option>
                    <option value="BLR">Kempegowda International (BLR) - Bengaluru</option>
                    <option value="AMD">Sardar Vallabhbhai Patel International (AMD) - Ahmedabad</option>
                    <option value="HYD">Rajiv Gandhi International (HYD) - Hyderabad</option>
                    <option value="CCU">Netaji Subhash Chandra Bose International (CCU) - Kolkata</option>
                    <option value="MAA">Chennai International (MAA) - Chennai</option>
                    <option value="GOI">Dabolim International (GOI) - Goa</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#181216] mb-1">Temporary Security Password *</label>
                <input type="password" name="password" required placeholder="Minimum 8 characters" 
                       class="w-full bg-[#F7F5F0] border border-[#E2DDD5] rounded-xl px-4 py-2.5 text-xs text-[#181216] font-medium focus:border-[#C59B27] focus:bg-white outline-none transition">
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E2DDD5]">
                <button type="button" onclick="closeAddManagerModal()" class="btn-secondary px-5 py-2.5 text-xs cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="btn-crimson px-6 py-2.5 text-xs uppercase tracking-wider shadow cursor-pointer">
                    Deploy Station Commander
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Staff Permissions -->
<div id="permissionsModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white border border-[#E2DDD5] w-full max-w-md rounded-2xl p-6 shadow-2xl animate-fadeIn text-[#181216]">
        <div class="flex justify-between items-center pb-4 mb-4 border-b border-[#E2DDD5]">
            <div>
                <h3 class="text-base font-bold text-[#181216] font-serif-luxury">Station Dispatch Privileges</h3>
                <p id="permManagerName" class="text-xs text-[#C59B27] font-bold mt-0.5"></p>
            </div>
            <button type="button" onclick="closePermissions()" class="w-8 h-8 rounded-full bg-[#F7F5F0] hover:bg-[#E2DDD5] flex items-center justify-center text-[#4B4348] hover:text-[#181216] transition cursor-pointer">
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <form id="permissionsForm" action="" method="POST" class="space-y-3.5">
            @csrf
            
            <div class="space-y-2.5">
                <label class="flex items-start gap-3 p-3 bg-[#F7F5F0] hover:bg-[#E2DDD5]/50 rounded-xl cursor-pointer transition border border-[#E2DDD5]">
                    <input type="checkbox" name="permissions[]" value="flights" class="w-4 h-4 mt-0.5 rounded text-[#2D0A1E] focus:ring-[#C59B27] border-[#E2DDD5]">
                    <div>
                        <span class="text-xs font-bold text-[#181216] block">Flight Scheduling &amp; Dispatch</span>
                        <span class="text-[11px] text-[#4B4348]">Authorize changes to flight timetables, gates, and statuses</span>
                    </div>
                </label>

                <label class="flex items-start gap-3 p-3 bg-[#F7F5F0] hover:bg-[#E2DDD5]/50 rounded-xl cursor-pointer transition border border-[#E2DDD5]">
                    <input type="checkbox" name="permissions[]" value="maintenance" class="w-4 h-4 mt-0.5 rounded text-[#2D0A1E] focus:ring-[#C59B27] border-[#E2DDD5]">
                    <div>
                        <span class="text-xs font-bold text-[#181216] block">Fleet Maintenance Authority</span>
                        <span class="text-[11px] text-[#4B4348]">Assign technicians, review airworthiness logs, log hangar reports</span>
                    </div>
                </label>

                <label class="flex items-start gap-3 p-3 bg-[#F7F5F0] hover:bg-[#E2DDD5]/50 rounded-xl cursor-pointer transition border border-[#E2DDD5]">
                    <input type="checkbox" name="permissions[]" value="bookings" class="w-4 h-4 mt-0.5 rounded text-[#2D0A1E] focus:ring-[#C59B27] border-[#E2DDD5]">
                    <div>
                        <span class="text-xs font-bold text-[#181216] block">Passenger &amp; Booking Manifest</span>
                        <span class="text-[11px] text-[#4B4348]">Manage passenger manifests, seat swap overrides, and boarding passes</span>
                    </div>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#E2DDD5]">
                <button type="button" onclick="closePermissions()" class="btn-secondary px-5 py-2.5 text-xs cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="btn-crimson px-6 py-2.5 text-xs uppercase tracking-wider shadow cursor-pointer">
                    Save Privileges
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddManagerModal() {
        document.getElementById('managerModal').classList.remove('hidden');
    }

    function closeAddManagerModal() {
        document.getElementById('managerModal').classList.add('hidden');
    }

    function managePermissions(id, name, permissions) {
        document.getElementById('permManagerName').innerText = 'Commander: ' + name;
        const form = document.getElementById('permissionsForm');
        form.action = `/admin/managers/permissions/${id}`;

        const checkboxes = form.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(cb => cb.checked = false);

        if (permissions) {
            let permArray = typeof permissions === 'string' ? JSON.parse(permissions) : permissions;
            if (Array.isArray(permArray)) {
                permArray.forEach(p => {
                    const cb = form.querySelector(`input[value="${p}"]`);
                    if (cb) cb.checked = true;
                });
            }
        }

        document.getElementById('permissionsModal').classList.remove('hidden');
    }

    function closePermissions() {
        document.getElementById('permissionsModal').classList.add('hidden');
    }
</script>
@endsection
