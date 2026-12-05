<form method="GET" class="panel p-3 mb-4 flex flex-wrap items-end gap-3 no-print">
    <div><label class="field-label">Desde</label><input type="date" name="desde" value="{{ $desde }}" class="input w-auto"></div>
    <div><label class="field-label">Hasta</label><input type="date" name="hasta" value="{{ $hasta }}" class="input w-auto"></div>
    <button class="btn btn-dark"><i class="fas fa-search"></i>Generar</button>
    <button type="button" onclick="window.print()" class="btn btn-secondary ml-auto"><i class="fas fa-print"></i>Imprimir</button>
</form>
