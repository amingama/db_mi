<div class="dn-tree-node d-flex flex-column align-items-center" data-dn-id="{{ $dn['id'] }}">

    <!-- Level 2 Card: Diresaun Nasionál (Design Matching Image 1) -->
    <div class="org-tree-card-wrapper position-relative text-center" data-node-id="dn_{{ $dn['id'] }}">
        
        <!-- Top Header Tag Box -->
        <div class="org-node-header-box mb-3">
            <div class="org-node-category text-info">
                {{ $dn['type_label'] ?? 'DIRESAUN NASIONAL' }}
                @if(!empty($dn['codigo']))
                    <span class="badge bg-info bg-opacity-10 text-info ms-1" style="font-size: 9px;">{{ $dn['codigo'] }}</span>
                @endif
            </div>
            <div class="org-node-title" title="{{ $dn['naran'] }}">
                {{ $dn['naran'] }}
            </div>
        </div>

        <!-- Main Leader Card with Overlapping Avatar -->
        <div class="org-node-main-card">
            
            <!-- Circular Avatar Photo -->
            <div class="org-node-avatar-wrapper" onclick="openEmployeeDetails({{ json_encode($dn['leader'] ?? null) }})" style="{{ $dn['leader'] ? 'cursor:pointer;' : '' }}">
                @if(!empty($dn['leader']['fotografia']))
                    <img src="{{ $dn['leader']['fotografia'] }}" alt="{{ $dn['leader']['naran_kompletu'] }}" class="org-node-avatar-img" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'org-node-avatar-placeholder\'><i class=\'bi bi-person-fill\'></i></div>';">
                @else
                    <div class="org-node-avatar-placeholder">
                        <i class="bi bi-person-fill"></i>
                    </div>
                @endif
            </div>

            <!-- Leader Details -->
            <div class="org-node-body">
                @if($dn['leader'])
                    <div class="org-node-name" title="{{ $dn['leader']['naran_formatadu'] }}"
                         onclick="openEmployeeDetails({{ json_encode($dn['leader']) }})" style="cursor: pointer;">
                        {{ strtoupper($dn['leader']['naran_kompletu']) }}
                    </div>
                    <div class="org-node-role">
                        {{ $dn['leader']['role_label'] ?? 'Diresaun Nasional' }}
                    </div>
                @else
                    <div class="org-node-name text-muted fst-italic" style="font-size: 11px;">
                        VAGO / MAMUK
                    </div>
                    <div class="org-node-role text-muted">
                        Diresaun Nasional
                    </div>
                @endif
                <div class="org-node-subtitle-cat">
                    {{ $dn['type_label'] ?? 'DIRESAUN NASIONAL' }}
                </div>

                <!-- Bottom Pill Button: "👥 X user" -> opens Modal (Image 2) -->
                <button type="button" class="btn-node-users-pill mt-2" 
                        onclick="openUnitMembersModal('{{ addslashes($dn['naran']) }}', '{{ addslashes($dn['type_label'] ?? 'DIRESAUN NASIONAL') }}', {{ json_encode($dn['membros'] ?? []) }})"
                        title="Haree lista funsionáriu sira iha {{ $dn['naran'] }}">
                    <i class="bi bi-people-fill me-1"></i>{{ $dn['total_funcionarios'] }} user
                </button>
            </div>
        </div>

        <!-- Toggle Button for Departments -->
        @if(!empty($dn['departamentus']))
            <button type="button" class="btn-toggle-branch" onclick="toggleBranch('dn_children_{{ $dn['id'] }}', this)" title="Loke/Taka Departamentu">
                <i class="bi bi-dash"></i>
            </button>
        @endif
    </div>

    <!-- Children Row (Level 3: Departamentus) -->
    @if(!empty($dn['departamentus']))
        <div id="dn_children_{{ $dn['id'] }}" class="tree-children-container tree-collapsible">
            <div class="tree-children-row gap-3">
                @foreach($dn['departamentus'] as $dep)
                    @include('estrutura.partials.dep_tree_node', ['dep' => $dep])
                @endforeach
            </div>
        </div>
    @endif

</div>
