define(['core/chartjs'], function(Chart) {
    return {
        init: function(canvasId, apiUrl, uid, year, noDataMessage) {
            const url = new URL(apiUrl, window.location.origin);
            url.searchParams.append('uid', uid);
            url.searchParams.append('year', year);

            fetch(url)
                .then(response => response.json())
                .then(response => {
                    const canvas = document.getElementById(canvasId);
                    if (!canvas) {
                        return;
                    }

                    if (!response.data || response.data.length === 0) {
                        const container = canvas.parentElement;
                        container.innerHTML = `<div class="alert alert-info">${noDataMessage}</div>`;
                        return;
                    }

                    const labels = response.data.map(item => item.titre);
                    const ctx = canvas.getContext('2d');

                    new Chart(ctx, {
                        type: 'radar',
                        data: {
                            labels: labels,
                            datasets:
                            [
                                {
                                    label: 'Valeur 1',
                                    data: response.data.map(item => item.valeur1),
                                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                    borderColor: 'rgb(54, 162, 235)',
                                    pointBackgroundColor: 'rgb(54, 162, 235)'
                                },
                                {
                                    label: 'Valeur 2',
                                    data: response.data.map(item => item.valeur2),
                                    backgroundColor: 'rgba(235, 20, 20, 0.2)',
                                    borderColor: 'rgb(160, 20, 20)',
                                    pointBackgroundColor: 'rgb(160, 20, 20)'
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false
                        }
                    });
                })
                .catch(() => {
                    const canvas = document.getElementById(canvasId);
                    if (canvas) {
                        const container = canvas.parentElement;
                        container.innerHTML = `<div class="alert alert-danger">Error when loading the data.</div>`;
                    }
                });
        }
    };
});