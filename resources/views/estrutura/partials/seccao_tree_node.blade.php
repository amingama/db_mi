<div class="seccao-tree-node d-flex flex-column align-items-center" data-seccao-id="{{ $sec['id'] }}">

    <!-- Level 4 Card: Secção (Design Matching Image 1) -->
    <div class="org-tree-card-wrapper position-relative text-center" data-node-id="sec_{{ $sec['id'] }}">
        
        <!-- Top Header Tag Box -->
        <div class="org-node-header-box mb-3">
            <div class="org-node-category text-purple" style="color: #7c3aed;">
                {{ $sec['type_label'] ?? 'SECCAO' }}
                @if(!empty($sec['codigo']))
                    <span class="badge text-white ms-1" style="background-color: #7c3aed; font-size: 9px;">{{ $sec['codigo'] }}</span>
                @endif
            </div>
            <div class="org-node-title" title="{{ $sec['naran'] }}">
                {{ $sec['naran'] }}
            </div>
        </div>

        <!-- Main Leader Card with Overlapping Avatar -->
        <div class="org-node-main-card">
            
            <!-- Circular Avatar Photo -->
            <div class="org-node-avatar-wrapper" onclick="openEmployeeDetails({{ json_encode($sec['leader'] ?? null) }})" style="{{ $sec['leader'] ? 'cursor:pointer;' : '' }}">
                @if(!empty($sec['leader']['fotografia']))
                    <img src="{{ $sec['leader']['fotografia'] }}" alt="{{ $sec['leader']['naran_kompletu'] }}" class="org-node-avatar-img" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'org-node-avatar-placeholder\'><i class=\'bi bi-person-fill\'></i></div>';">
                @else
                    <div class="org-node-avatar-placeholder">
                        <i class="bi bi-person-fill"></i>
                    </div>
                @endif
            </div>

            <!-- Leader Details -->
            <div class="org-node-body">
                @if($sec['leader'])
                    <div class="org-node-name" title="{{ $sec['leader']['naran_formatadu'] }}"
                         onclick="openEmployeeDetails({{ json_encode($sec['leader']) }})" style="cursor: pointer;">
                        {{ strtoupper($sec['leader']['naran_kompletu']) }}
                    </div>
                    <div class="org-node-role">
                        {{ $sec['leader']['role_label'] ?? 'Secção' }}
                    </div>
                @else
                    <div class="org-node-name text-muted fst-italic" style="font-size: 11px;">
                        VAGO / MAMUK
                    </div>
                    <div class="org-node-role text-muted">
                        Chefe Secção
                    </div>
                @endif
                <div class="org-node-subtitle-cat">
                    {{ $sec['type_label'] ?? 'SECCAO' }}
                </div>

                <!-- Bottom Pill Button: "👥 X user" -> opens Modal (Image 2) -->
                <button type="button" class="btn-node-users-pill mt-2" 
                        onclick="openUnitMembersModal('{{ addslashes($sec['naran']) }}', '{{ addslashes($sec['type_label'] ?? 'SECCAO') }}', {{ json_encode($sec['membros'] ?? []) }})"
                        title="Haree lista funsionáriu sira iha {{ $sec['naran'] }}">
                    <i class="bi bi-people-fill me-1"></i>{{ $sec['total_funcionarios'] }} user
                </button>
            </div>
        </div>

    </div>

</div>
