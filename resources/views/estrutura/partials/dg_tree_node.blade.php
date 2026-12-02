<div class="dg-tree-column d-flex flex-column align-items-center" data-dg-id="{{ $dg['id'] }}">

    <!-- Level 1 Card: Diresaun Jerál / Gabinete (Design Matching Image 1) -->
    <div class="org-tree-card-wrapper position-relative text-center" data-node-id="dg_{{ $dg['id'] }}">
        
        <!-- Top Header Tag Box -->
        <div class="org-node-header-box mb-3">
            <div class="org-node-category text-primary">
                {{ $dg['type_label'] ?? 'DIRESAUN JERAL' }}
                @if(!empty($dg['codigo']))
                    <span class="badge bg-primary bg-opacity-10 text-primary ms-1" style="font-size: 9px;">{{ $dg['codigo'] }}</span>
                @endif
            </div>
            <div class="org-node-title" title="{{ $dg['naran'] }}">
                {{ $dg['naran'] }}
            </div>
        </div>

        <!-- Main Leader Card with Overlapping Avatar -->
        <div class="org-node-main-card">
            
            <!-- Circular Avatar Photo -->
            <div class="org-node-avatar-wrapper" onclick="openEmployeeDetails({{ json_encode($dg['leader'] ?? null) }})" style="{{ $dg['leader'] ? 'cursor:pointer;' : '' }}">
                @if(!empty($dg['leader']['fotografia']))
                    <img src="{{ $dg['leader']['fotografia'] }}" alt="{{ $dg['leader']['naran_kompletu'] }}" class="org-node-avatar-img" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'org-node-avatar-placeholder\'><i class=\'bi bi-person-fill\'></i></div>';">
                @else
                    <div class="org-node-avatar-placeholder">
                        <i class="bi bi-person-fill"></i>
                    </div>
                @endif
            </div>

            <!-- Leader Details -->
            <div class="org-node-body">
                @if($dg['leader'])
                    <div class="org-node-name" title="{{ $dg['leader']['naran_formatadu'] }}" 
                         onclick="openEmployeeDetails({{ json_encode($dg['leader']) }})" style="cursor: pointer;">
                        {{ strtoupper($dg['leader']['naran_kompletu']) }}
                    </div>
                    <div class="org-node-role">
                        {{ $dg['leader']['role_label'] ?? 'Diresaun Geral' }}
                    </div>
                @else
                    <div class="org-node-name text-muted fst-italic" style="font-size: 11px;">
                        VAGO / MAMUK
                    </div>
                    <div class="org-node-role text-muted">
                        Diresaun Geral
                    </div>
                @endif
                <div class="org-node-subtitle-cat">
                    {{ $dg['type_label'] ?? 'DIRESAUN JERAL' }}
                </div>

                <!-- Bottom Pill Button: "👥 X user" -> opens Modal (Image 2) -->
                <button type="button" class="btn-node-users-pill mt-2" 
                        onclick="openUnitMembersModal('{{ addslashes($dg['naran']) }}', '{{ addslashes($dg['type_label'] ?? 'DIRESAUN JERAL') }}', {{ json_encode($dg['membros'] ?? []) }})"
                        title="Haree lista funsionáriu sira iha {{ $dg['naran'] }}">
                    <i class="bi bi-people-fill me-1"></i>{{ $dg['total_funcionarios'] }} user
                </button>
            </div>
        </div>

        <!-- Toggle Button for Children -->
        @if(!empty($dg['diresoens_nacionais']))
            <button type="button" class="btn-toggle-branch" onclick="toggleBranch('dg_children_{{ $dg['id'] }}', this)" title="Loke/Taka Diresaun Nasionál">
                <i class="bi bi-dash"></i>
            </button>
        @endif
    </div>

    <!-- Children Row (Level 2: Diresoens Nasionais) -->
    @if(!empty($dg['diresoens_nacionais']))
        <div id="dg_children_{{ $dg['id'] }}" class="tree-children-container tree-collapsible">
            <div class="tree-children-row gap-4">
                @foreach($dg['diresoens_nacionais'] as $dn)
                    @include('estrutura.partials.dn_tree_node', ['dn' => $dn])
                @endforeach
            </div>
        </div>
    @endif

</div>
