// Search and filtering (Milar MES — Laravel)
class FilterManager {
    constructor() {
        this.currentFilters = { status: 'all', priority: 'all', search: '' };
        this.init();
    }
    init() {
        this.setupEventListeners();
        this.loadSavedFilters();
    }
    setupEventListeners() {
        var searchInput = document.getElementById('searchInput');
        if (searchInput) searchInput.addEventListener('input', function(e) { filterManager.currentFilters.search = e.target.value; filterManager.applyFilters(); filterManager.saveFilters(); });
        document.querySelectorAll('.chip').forEach(function(chip) {
            chip.addEventListener('click', function(e) {
                var filterType = e.target.dataset.filter, filterValue = e.target.dataset.value;
                if (filterType && filterValue) {
                    document.querySelectorAll('.chip').forEach(function(c) { if (c.dataset.filter === filterType) c.classList.remove('active'); });
                    e.target.classList.add('active');
                    filterManager.currentFilters[filterType] = filterValue;
                    filterManager.applyFilters();
                    filterManager.saveFilters();
                }
            });
        });
        var defectTypeFilter = document.getElementById('defectTypeFilter');
        if (defectTypeFilter) defectTypeFilter.addEventListener('change', function(e) { filterManager.filterDefectsByType(e.target.value); });
    }
    applyFilters() {
        var orders = (typeof dataManager !== 'undefined' && dataManager.orders) ? dataManager.orders : [];
        var search = (this.currentFilters.search || '').toLowerCase();
        var filtered = orders.filter(function(order) {
            if (search && !(order.id.toLowerCase().includes(search) || order.product.toLowerCase().includes(search) || (order.article && order.article.toLowerCase().includes(search)))) return false;
            if (this.currentFilters.status !== 'all' && order.status !== this.currentFilters.status) return false;
            if (this.currentFilters.priority !== 'all' && order.priority !== this.currentFilters.priority) return false;
            return true;
        }.bind(this));
        this.renderFilteredOrders(filtered);
    }
    renderFilteredOrders(orders) {
        var tableBody = document.querySelector('#ordersTable tbody');
        if (!tableBody) return;
        tableBody.innerHTML = '';
        orders.forEach(function(order) {
            var row = document.createElement('tr');
            var statusBadge = dataManager.getStatusBadge(order.status);
            var priorityClass = dataManager.getPriorityClass(order.priority);
            row.innerHTML = '<td>' + order.id + '</td><td>' + order.product + '</td><td>' + order.article + '</td><td>' + statusBadge + '</td><td>' + order.currentOperation + '</td><td class="' + priorityClass + '">' + dataManager.getPriorityText(order.priority) + '</td><td>' + order.quantity + '</td><td>' + order.createdAt + '</td><td><button class="btn-action" onclick="dataManager.editOrder(\'' + order.id + '\')"><span class="material-icons">edit</span></button></td>';
            tableBody.appendChild(row);
        });
        if (orders.length === 0) {
            var emptyRow = document.createElement('tr');
            emptyRow.innerHTML = '<td colspan="9" style="text-align:center;padding:40px;color:var(--text-secondary)"><span class="material-icons" style="font-size:48px;display:block;margin-bottom:16px">search_off</span><div>Заказы не найдены</div></td>';
            tableBody.appendChild(emptyRow);
        }
    }
    filterDefectsByType(type) {
        var defects = (typeof dataManager !== 'undefined' && dataManager.defects) ? dataManager.defects : [];
        if (type !== 'all') defects = defects.filter(function(d) { return d.severity === type; });
        this.renderFilteredDefects(defects);
    }
    renderFilteredDefects(defects) {
        var table = document.getElementById('defectsTable');
        if (!table) return;
        var tbody = table.querySelector('tbody');
        tbody.innerHTML = '';
        defects.forEach(function(defect) {
            var row = document.createElement('tr');
            row.innerHTML = '<td>' + defect.id + '</td><td>' + defect.batch + '</td><td>' + dataManager.getDefectTypeText(defect.type) + '</td><td>' + defect.cause + '</td><td>' + dataManager.getOperationText(defect.operation) + '</td><td class="severity-' + defect.severity + '">' + dataManager.getSeverityText(defect.severity) + '</td><td>' + defect.date + '</td><td>' + dataManager.getDefectStatusText(defect.status) + '</td>';
            tbody.appendChild(row);
        });
        if (defects.length === 0) {
            var emptyRow = document.createElement('tr');
            emptyRow.innerHTML = '<td colspan="8" style="text-align:center;padding:40px;color:var(--text-secondary)">Дефекты не найдены</td>';
            tbody.appendChild(emptyRow);
        }
    }
    saveFilters() { try { localStorage.setItem('orderFilters', JSON.stringify(this.currentFilters)); } catch (e) {} }
    loadSavedFilters() {
        try {
            var saved = localStorage.getItem('orderFilters');
            if (saved) { this.currentFilters = Object.assign({}, this.currentFilters, JSON.parse(saved)); this.applySavedFilters(); }
        } catch (e) {}
    }
    applySavedFilters() {
        var searchInput = document.getElementById('searchInput');
        if (searchInput && this.currentFilters.search) searchInput.value = this.currentFilters.search;
        document.querySelectorAll('.chip').forEach(function(chip) {
            var ft = chip.dataset.filter, fv = chip.dataset.value;
            if (ft && (this.currentFilters[ft] === fv || (fv === 'all' && this.currentFilters[ft] === 'all'))) chip.classList.add('active');
            else chip.classList.remove('active');
        }.bind(this));
        this.applyFilters();
    }
    clearFilters() {
        this.currentFilters = { status: 'all', priority: 'all', search: '' };
        var searchInput = document.getElementById('searchInput');
        if (searchInput) searchInput.value = '';
        document.querySelectorAll('.chip').forEach(function(chip) { chip.classList.toggle('active', chip.dataset.value === 'all'); });
        this.applyFilters();
        this.saveFilters();
    }
}
var filterManager = new FilterManager();
