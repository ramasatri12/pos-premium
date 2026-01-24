import ApexCharts from 'apexcharts';

export default (chartData) => ({
    chart: null,
    
    init() {
        if (!chartData || !chartData.values || !chartData.labels) return;

        const options = {
            series: [{
                name: 'Omzet',
                data: chartData.values
            }],
            chart: {
                type: 'area', 
                height: 320,
                fontFamily: 'inherit',
                toolbar: { show: false },
                zoom: { enabled: false }
            },
            colors: ['#0d9488'],
            dataLabels: { enabled: false },
            stroke: {
                curve: 'smooth',
                width: 2
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.4,
                    opacityTo: 0.05,
                    stops: [0, 90, 100]
                }
            },
            xaxis: {
                categories: chartData.labels,
                axisBorder: { show: false },
                axisTicks: { show: false },
                labels: {
                    style: { colors: '#64748b', fontSize: '12px' }
                }
            },
            yaxis: {
                labels: {
                    style: { colors: '#64748b', fontSize: '12px' },
                    formatter: (value) => {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                    }
                }
            },
            tooltip: {
                theme: 'light',
                y: {
                    formatter: (value) => {
                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                    }
                }
            },
            grid: {
                borderColor: '#f1f5f9',
                strokeDashArray: 4,
                padding: { top: 0, right: 0, bottom: 0, left: 10 } 
            }
        };

        this.chart = new ApexCharts(this.$refs.chartEl, options);
        this.chart.render();
    }
});