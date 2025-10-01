// Lógica del Mini-Dashboard (JS Vanilla con elementos React-like)
// Carga datos via fetch a PHP API, con fallback a mock
// Gráfica: Contratos por App (barras con Chart.js)

document.addEventListener('DOMContentLoaded', function() {
    // Datos mock de fallback (basados en SQL inserts)
    const mockKPIs = {
        total_users: 5,
        total_apps: 3,
        total_contracts: 10,
        valor_total: 1100.00
    };

    const mockContracts = [
        { app: 'App Movil 1', count: 4 },
        { app: 'Web Dashboard', count: 3 },
        { app: 'API Service', count: 3 }
    ];

    // Función para cargar KPIs
    async function loadKPIs() {
        try {
            const response = await fetch('../backend/api.php?action=kpis');
            if (!response.ok) throw new Error('Error en fetch');
            const data = await response.json();
            if (data.success) {
                document.getElementById('total-users').textContent = data.kpis.total_users;
                document.getElementById('total-apps').textContent = data.kpis.total_apps;
                document.getElementById('total-contracts').textContent = data.kpis.total_contracts;
                document.getElementById('valor-total').textContent = `$${data.kpis.valor_total.toFixed(2)}`;
            } else {
                throw new Error(data.error);
            }
        } catch (error) {
            console.warn('Usando datos mock para KPIs:', error);
            document.getElementById('total-users').textContent = mockKPIs.total_users;
            document.getElementById('total-apps').textContent = mockKPIs.total_apps;
            document.getElementById('total-contracts').textContent = mockKPIs.total_contracts;
            document.getElementById('valor-total').textContent = `$${mockKPIs.valor_total.toFixed(2)}`;
        }
    }

    // Función para cargar y renderizar gráfica
    async function loadChart() {
        let chartData = { labels: [], data: [] };

        try {
            const response = await fetch('../backend/api.php?action=contracts');
            if (!response.ok) throw new Error('Error en fetch');
            const apiData = await response.json();
            if (apiData.success) {
                // Agrupar contratos por app
                const appCounts = {};
                apiData.data.forEach(contract => {
                    const appName = contract.app;
                    appCounts[appName] = (appCounts[appName] || 0) + 1;
                });
                chartData.labels = Object.keys(appCounts);
                chartData.data = Object.values(appCounts);
            } else {
                throw new Error(apiData.error);
            }
        } catch (error) {
            console.warn('Usando datos mock para gráfica:', error);
            chartData = {
                labels: mockContracts.map(c => c.app),
                data: mockContracts.map(c => c.count)
            };
        }

        // Renderizar gráfica con Chart.js
        const ctx = document.getElementById('contractsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Número de Contratos',
                    data: chartData.data,
                    backgroundColor: ['#3498db', '#e74c3c', '#2ecc71'],
                    borderColor: ['#2980b9', '#c0392b', '#27ae60'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                },
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: 'Contratos por Aplicación' }
                }
            }
        });
    }

    // Cargar datos al iniciar
    loadKPIs();
    loadChart();
});
