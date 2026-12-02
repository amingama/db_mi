@php
    $backups = $extraData['backups'] ?? [];
@endphp

<div>
    <!-- Backup Creation Banner -->
    <div class="card rounded-4 border-0 p-4 bg-dark text-white shadow-sm mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <h5 class="fw-bold mb-1 text-warning"><i class="bi bi-database-fill-gear me-2"></i>Kria Backup Base de Dadus Agora</h5>
                <p class="text-white-50 small mb-0">
                    Kria snapshot SQL kompletu husi tabela hotu (Agenda, Absénsia, Funsionáriu, Sugestões, Karta, Konfigurasaun).
                </p>
            </div>
            <form action="{{ route('konfigurasaun_sistema.backup.create') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-warning text-dark fw-bold rounded-pill px-4 shadow">
                    <i class="bi bi-cloud-arrow-down-fill me-1"></i>Kria Backup Foun
                </button>
            </form>
        </div>
    </div>

    <!-- Backup Records Table -->
    <div class="card rounded-4 border p-4 bg-white shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold text-dark mb-0"><i class="bi bi-archive-fill text-primary me-2"></i>Lista Ficheiru Backup Rai Iha Servidor</h6>
            <span class="badge bg-secondary rounded-pill">{{ count($backups) }} Ficheiru</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Naran Ficheiru</th>
                        <th>Tipu</th>
                        <th>Tamanho</th>
                        <th>Data Kria</th>
                        <th>Kria Husi</th>
                        <th>Status</th>
                        <th class="text-end">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($backups as $b)
                        <tr>
                            <td class="fw-bold text-dark">
                                <i class="bi bi-file-earmark-code text-primary me-1"></i>{{ $b->file_name }}
                            </td>
                            <td><span class="badge bg-info bg-opacity-10 text-dark border">{{ strtoupper($b->type) }}</span></td>
                            <td class="font-monospace">{{ $b->formatted_size }}</td>
                            <td>{{ $b->created_at ? $b->created_at->format('d/m/Y H:i:s') : '-' }}</td>
                            <td>{{ $b->creator?->name ?? 'Sistema' }}</td>
                            <td>
                                @if($b->status === 'completed')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">Kompletu</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Falla</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('konfigurasaun_sistema.backup.download', $b->id) }}" class="btn btn-outline-primary" title="Download SQL">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-warning text-dark" title="Restaura Base de Dadus" onclick="confirmRestore('{{ $b->id }}', '{{ $b->file_name }}')">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" title="Hamos" onclick="confirmDeleteBackup('{{ $b->id }}', '{{ $b->file_name }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-database-slash fs-2 d-block mb-1"></i>
                                Seidauk iha ficheiru backup. Klike botaun 'Kria Backup Foun' iha leten hodi kria primeiru backup.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Restore Confirmation -->
<form id="restoreForm" method="POST" class="d-none">
    @csrf
</form>

<!-- Modal Delete Confirmation -->
<form id="deleteBackupForm" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

<script>
    function confirmRestore(id, name) {
        if (confirm("ATENSAUN: Ita-boot certu hakarak restaura base de dadus husi backup '" + name + "'?\n\nDadus atual sei troka ho dadus husi backup ne'e!")) {
            const f = document.getElementById('restoreForm');
            f.action = "{{ url('konfigurasaun-sistema/backup/restore') }}/" + id;
            f.submit();
        }
    }

    function confirmDeleteBackup(id, name) {
        if (confirm("Ita-boot certu hakarak hamos ficheiru backup '" + name + "'?")) {
            const f = document.getElementById('deleteBackupForm');
            f.action = "{{ url('konfigurasaun-sistema/backup') }}/" + id;
            f.submit();
        }
    }
</script>
