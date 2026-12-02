<div class="dep-tree-node d-flex flex-column align-items-center" data-dep-id="{{ $dep['id'] }}">

    <!-- Level 3 Card: Departamentu (Design Matching Image 1) -->
    <div class="org-tree-card-wrapper position-relative text-center" data-node-id="dep_{{ $dep['id'] }}">
        
        <!-- Top Header Tag Box -->
        <div class="org-node-header-box mb-3">
            <div class="org-node-category text-teal" style="color: #0d9488;">
                {{ $dep['type_label'] ?? 'DEPARTAMENTU' }}
                @if(!empty($dep['codigo']))
                    <span class="badge bg-opacity-10 text-white ms-1" style="background-color: #0d9488; font-size: 9px;">{{ $dep['codigo'] }}</span>
                @endif
            </div>
            <div class="org-node-title" title="{{ $dep['naran'] }}">
                {{ $dep['naran'] }}
            </div>
        </div>

        <!-- Main Leader Card with Overlapping Avatar -->
        <div class="org-node-main-card">
            
            <!-- Circular Avatar Photo -->
            <div class="org-node-avatar-wrapper" onclick="openEmployeeDetails({{ json_encode($dep['leader'] ?? null) }})" style="{{ $dep['leader'] ? 'cursor:pointer;' : '' }}">
                @if(!empty($dep['leader']['fotografia']))
                    <img src="{{ $dep['leader']['fotografia'] }}" alt="{{ $dep['leader']['naran_kompletu'] }}" class="org-node-avatar-img" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'org-node-avatar-placeholder\'><i class=\'bi bi-person-fill\'></i></div>';">
                @else
                    <div class="org-node-avatar-placeholder">
                        <i class="bi bi-person-fill"></i>
                    </div>
                @endif
            </div>

            <!-- Leader Details -->
            <div class="org-node-body">
                @if($dep['leader'])
                    <div class="org-node-name" title="{{ $dep['leader']['naran_formatadu'] }}"
                         onclick="openEmployeeDetails({{ json_encode($dep['leader']) }})" style="cursor: pointer;">
                        {{ strtoupper($dep['leader']['naran_kompletu']) }}
                    </div>
                    <div class="org-node-role">
                        {{ $dep['leader']['role_label'] ?? 'Departamentu' }}
                    </div>
                @else
                    <div class="org-node-name text-muted fst-italic" style="font-size: 11px;">
                        VAGO / MAMUK
                    </div>
                    <div class="org-node-role text-muted">
                        Departamentu
                    </div>
                @endif
                <div class="org-node-subtitle-cat">
                    {{ $dep['type_label'] ?? 'DEPARTAMENTU' }}
                </div>

                <!-- Bottom Pill Button: "👥 X user" -> opens Modal (Image 2) -->
                <button type="button" class="btn-node-users-pill mt-2" 
                        onclick="openUnitMembersModal('{{ addslashes($dep['naran']) }}', '{{ addslashes($dep['type_label'] ?? 'DEPARTAMENTU') }}', {{ json_encode($dep['membros'] ?? []) }})"
                        title="Haree lista funsionáriu sira iha {{ $dep['naran'] }}">
                    <i class="bi bi-people-fill me-1"></i>{{ $dep['total_funcionarios'] }} user
                </button>
            </div>
        </div>

        <!-- Toggle Button for Child Secções (if any) -->
        @if(!empty($dep['seccaos']))
            <button type="button" class="btn-toggle-branch" onclick="toggleBranch('dep_children_{{ $dep['id'] }}', this)" title="Loke/Taka Secção">
                <i class="bi bi-dash"></i>
            </button>
        @endif
    </div>

    <!-- Children Row (Level 4: Secção cascade under Departamentu) -->
    @if(!empty($dep['seccaos']))
        <div id="dep_children_{{ $dep['id'] }}" class="tree-children-container tree-collapsible">
            <div class="tree-children-row gap-3">
                @foreach($dep['seccaos'] as $sec)
                    @include('estrutura.partials.seccao_tree_node', ['sec' => $sec])
                @endforeach
            </div>
        </div>
    @endif

</div>
