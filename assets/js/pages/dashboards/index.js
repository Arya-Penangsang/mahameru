$(function() {
    const base_url = "https://mahameru.wonosobokab.go.id";
    let params = new URL(window.location.href).searchParams;

    const loadChart = () => {
        axios.get(`/api/dashboard/arsip/chart-data?start=${params.get('start')}&end=${params.get('end')}&rentang=${params.get('rentang')}`)
            .then(async res => {
                let label = [];
                let series = [];

                await res.data.data.forEach(item => {
                    label.push(item.formatted_date);
                    series.push(item.count)
                })

                var options = {
                	series: [{
                		name: 'Arsip diunggah',
                		data: series
                	}],
                	chart: {
                		height: 400,
                		type: 'bar',
                	},
                	plotOptions: {
                		bar: {
                            borderRadius: 10,
                			dataLabels: {
                				position: 'top', // top, center, bottom
                			},
                		}
                	},
                	dataLabels: {
                		enabled: true,
                		formatter: function (val) {
                			return new Intl.NumberFormat('id-ID').format(val);
                		},
                		offsetY: -20,
                		style: {
                			fontSize: '12px',
                			colors: ["#304758"]
                		}
                	},

                	xaxis: {
                		categories: label,
                		position: 'bottom',
                		axisBorder: {
                			show: false
                		},
                		axisTicks: {
                			show: false
                		},
                		crosshairs: {
                			fill: {
                				type: 'gradient',
                				gradient: {
                					colorFrom: '#D8E3F0',
                					colorTo: '#BED1E6',
                					stops: [0, 100],
                					opacityFrom: 0.4,
                					opacityTo: 0.5,
                				}
                			}
                		},
                		tooltip: {
                			enabled: true,
                		}
                	},
                	yaxis: {
                		axisBorder: {
                			show: false
                		},
                		axisTicks: {
                			show: false,
                		},
                		labels: {
                			show: false,
                			formatter: function (val) {
                				return new Intl.NumberFormat('id-ID').format(val);
                			}
                		}

                	}
                };

                var chart = new ApexCharts(document.querySelector(".amp-pxl"), options);
                chart.render();
            })
    }

    const loadHistoricalViewChart = () => {
        axios.get(`/api/dashboard/arsip/viewer-data?start=${params.get('start')}&end=${params.get('end')}&rentang=${params.get('rentang')}`)
            .then(async res => {
                console.log(res)
                let label = [];
                let series = [];

                await res.data.data.forEach(item => {
                    label.push(item.formatted_date);
                    series.push(item.count)
                })

                var options = {
                	series: [{
                		name: 'Kunjungan',
                		data: series
                	}],
                	chart: {
                		height: 400,
                		type: 'bar',
                	},
                	plotOptions: {
                		bar: {
                            borderRadius: 10,
                			dataLabels: {
                				position: 'top', // top, center, bottom
                			},
                		}
                	},
                	dataLabels: {
                		enabled: true,
                		formatter: function (val) {
                			return new Intl.NumberFormat('id-ID').format(val);
                		},
                		offsetY: -20,
                		style: {
                			fontSize: '12px',
                			colors: ["#304758"]
                		}
                	},

                	xaxis: {
                		categories: label,
                		position: 'bottom',
                		axisBorder: {
                			show: false
                		},
                		axisTicks: {
                			show: false
                		},
                		crosshairs: {
                			fill: {
                				type: 'gradient',
                				gradient: {
                					colorFrom: '#D8E3F0',
                					colorTo: '#BED1E6',
                					stops: [0, 100],
                					opacityFrom: 0.4,
                					opacityTo: 0.5,
                				}
                			}
                		},
                		tooltip: {
                			enabled: true,
                		}
                	},
                	yaxis: {
                		axisBorder: {
                			show: false
                		},
                		axisTicks: {
                			show: false,
                		},
                		labels: {
                			show: false,
                			formatter: function (val) {
                				return new Intl.NumberFormat('id-ID').format(val);
                			}
                		}

                	}
                };

                console.log(series);
                var chart = new ApexCharts(document.querySelector(".arsip-dilihat-chart"), options);
                chart.render();
            })
    }

    const loadUniqueHistoricalViewChart = () => {
        axios.get(`/api/dashboard/arsip/unique-viewer-data?start=${params.get('start')}&end=${params.get('end')}&rentang=${params.get('rentang')}`)
            .then(async res => {
                console.log(res)
                let label = [];
                let series = [];

                await res.data.data.forEach(item => {
                    label.push(item.formatted_date);
                    series.push(item.count)
                })

                var options = {
                	series: [{
                		name: 'Pengunjung',
                		data: series
                	}],
                	chart: {
                		height: 400,
                		type: 'bar',
                	},
                	plotOptions: {
                		bar: {
                            borderRadius: 10,
                			dataLabels: {
                				position: 'top', // top, center, bottom
                			},
                		}
                	},
                	dataLabels: {
                		enabled: true,
                		formatter: function (val) {
                			return new Intl.NumberFormat('id-ID').format(val);
                		},
                		offsetY: -20,
                		style: {
                			fontSize: '12px',
                			colors: ["#304758"]
                		}
                	},

                	xaxis: {
                		categories: label,
                		position: 'bottom',
                		axisBorder: {
                			show: false
                		},
                		axisTicks: {
                			show: false
                		},
                		crosshairs: {
                			fill: {
                				type: 'gradient',
                				gradient: {
                					colorFrom: '#D8E3F0',
                					colorTo: '#BED1E6',
                					stops: [0, 100],
                					opacityFrom: 0.4,
                					opacityTo: 0.5,
                				}
                			}
                		},
                		tooltip: {
                			enabled: true,
                		}
                	},
                	yaxis: {
                		axisBorder: {
                			show: false
                		},
                		axisTicks: {
                			show: false,
                		},
                		labels: {
                			show: false,
                			formatter: function (val) {
                				return new Intl.NumberFormat('id-ID').format(val);
                			}
                		}

                	}
                };

                console.log(series);
                var chart = new ApexCharts(document.querySelector(".pengunjung-unik-chart"), options);
                chart.render();
            })
    }

    loadChart();
    loadHistoricalViewChart();
    loadUniqueHistoricalViewChart();

    $(document).on('click', 'tr', function() {
        let id = $(this).data('id');
        if(id) {
            window.location.href = '/dashboard/arsip/detail/'+id;
        }
    })
})