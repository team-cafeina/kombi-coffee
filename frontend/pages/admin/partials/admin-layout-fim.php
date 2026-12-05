            </main>
        </div>
    </div>
</div>

<script>
function toggleSidebar() {
    document.getElementById('adminSidebar').classList.toggle('-translate-x-full');
    document.getElementById('sidebarOverlay').classList.toggle('hidden');
}

// Copia o título de cada coluna para as células (usado no layout em cards do celular).
document.querySelectorAll('table.k-table').forEach(function (tabela) {
    const titulos = Array.from(tabela.querySelectorAll('thead th')).map(function (th) {
        return th.textContent.trim();
    });
    tabela.querySelectorAll('tbody tr').forEach(function (linha) {
        Array.from(linha.children).forEach(function (celula, indice) {
            if (indice > 0 && !celula.hasAttribute('colspan') && titulos[indice]) {
                celula.dataset.label = titulos[indice];
            }
        });
    });
});
</script>
</body>
</html>
