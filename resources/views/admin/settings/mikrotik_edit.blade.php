@extends('layouts.enterprise.admin')

@section('title', 'Edit Router')
@section('page-title-prefix', 'Infrastructure')
@section('page-title-suffix', 'Edit ' . $router->name)

@section('topbar-stats')
    <x-enterprise.back-button route="admin.settings.mikrotik.routers" />
@endsection

@section('content')
<div class="p-8 max-w-2xl mx-auto animate-in fade-in slide-in-from-bottom-4 duration-700">
    <x-enterprise.premium-card class="p-10 border-slate-200/60 bg-white">
        <form action="{{ route('admin.settings.mikrotik.update', $router) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <div class="flex items-center gap-5 mb-4">
                <div class="w-12 h-12 bg-brand-indigo text-white rounded-2xl flex items-center justify-center shadow-lg shadow-brand-indigo/20">
                    <i data-lucide="server" class="w-6 h-6"></i>
                </div>
                <div>
                   <h3 class="text-xl font-headings font-black text-saas-text-heading tracking-tight uppercase italic leading-none">Edit Mikrotik Node</h3>
                   <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.3em] mt-2">Update configuration for {{ $router->name }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="col-span-2">
                    <x-enterprise.form-group label="NAS Identity">
                        <x-enterprise.input name="name" value="{{ $router->name }}" icon="tag" required />
                    </x-enterprise.form-group>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <x-enterprise.form-group label="Router Host">
                        <x-enterprise.input name="host" value="{{ $router->host }}" icon="globe" required />
                    </x-enterprise.form-group>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <x-enterprise.form-group label="API Port">
                        <x-enterprise.input type="number" name="port" value="{{ $router->port }}" icon="binary" required />
                    </x-enterprise.form-group>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <x-enterprise.form-group label="Username">
                        <x-enterprise.input name="username" value="{{ $router->username }}" icon="user" required />
                    </x-enterprise.form-group>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <x-enterprise.form-group label="Password (Leave blank to keep current)">
                        <x-enterprise.input type="password" name="password" icon="key" placeholder="••••••••" />
                    </x-enterprise.form-group>
                </div>

                <div class="col-span-2 sm:col-span-1 border-t border-slate-100 pt-6">
                    <x-enterprise.form-group label="OS Version">
                        <select name="ros_version" class="w-full bg-slate-50 border-slate-200 rounded-xl text-[12px] font-bold p-3">
                            <option value="v6" {{ $router->ros_version == 'v6' ? 'selected' : '' }}>RouterOS v6 (SSTP)</option>
                            <option value="v7" {{ $router->ros_version == 'v7' ? 'selected' : '' }}>RouterOS v7 (WireGuard)</option>
                        </select>
                    </x-enterprise.form-group>
                </div>
                <div class="col-span-2 sm:col-span-1 border-t border-slate-100 pt-6">
                    <x-enterprise.form-group label="Network Topology">
                         <x-enterprise.toggle 
                            name="has_public_ip" 
                            label="Public IP Available" 
                            :checked="$router->has_public_ip" 
                        />
                    </x-enterprise.form-group>
                </div>

                <div class="col-span-2 bg-slate-50 p-6 rounded-2xl border border-slate-100">
                    <x-enterprise.toggle 
                        name="is_active" 
                        label="Router is Active" 
                        description="System will monitor and sync with this router." 
                        :checked="$router->is_active" 
                    />
                </div>
            </div>

            <div class="pt-4">
                <x-enterprise.button type="submit" variant="primary" size="lg" class="w-full shadow-glow-indigo h-14">
                    <i data-lucide="save" class="w-4 h-4 mr-2"></i> Save Configuration
                </x-enterprise.button>
            </div>
        </form>
    </x-enterprise.premium-card>
</div>
@endsection
