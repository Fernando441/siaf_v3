$(document).ready(function () {
	let graficasCreadas = false;
	$("#grafica").click(function () {
		$("#div_grafica").stop(true, true).slideToggle(300, function () {
			if ($(this).is(":visible") && !graficasCreadas) {
				
				graficaVehiculosEstados();
				graficaVehiculosModelos();
				graficaVehiculosVendidos();
				graficasCreadas = true;
			}
		});
	});

	function graficaVehiculosEstados() {
	    var datos = window.datosVehiculosEstados || {};

	    var estados = Object.keys(datos);
	    var cantidades = Object.values(datos);

	    // Generar un color aleatorio por cada estado
	    var coloresAleatorios = estados.map(() => {
	        return `rgb(
	            ${Math.floor(Math.random() * 256)},
	            ${Math.floor(Math.random() * 256)},
	            ${Math.floor(Math.random() * 256)}
	        )`;
	    });

	    new Chart(document.getElementById('graficaVehiculosEstados'), {
	        type: 'bar',
	        data: {
	            labels: estados,
	            datasets: [{
	                label: 'Vehículos',
	                data: cantidades,
	                backgroundColor: coloresAleatorios,
	                hoverOffset: 4
	            }]
	        },
	        options: {
	            responsive: true,
	            plugins: {
	                title: {
	                    display: true,
	                    text: 'Total de unidades (Estados)'
	                },
	                legend: {
	                    display: false
	                }
	            },
	            scales: {
	                x: {
	                    ticks: {
	                        autoSkip: false
	                    }
	                },
	                y: {
	                    beginAtZero: true,
	                    ticks: {
	                        precision: 0
	                    }
	                }
	            }
	        }
	    });
	}

	function graficaVehiculosModelos(){
	    var datos = window.datosVehiculosModelo || {};

	    var estados = Object.keys(datos);
	    var cantidades = Object.values(datos);

	    // Generar un color aleatorio por cada estado
	    var coloresAleatorios = estados.map(() => {
	        return `rgb(
	            ${Math.floor(Math.random() * 256)},
	            ${Math.floor(Math.random() * 256)},
	            ${Math.floor(Math.random() * 256)}
	        )`;
	    });

	    new Chart(document.getElementById('graficaVehiculosModelo'), {
	        type: 'line',
	        data: {
	            labels: estados,
	            datasets: [{
	                label: 'Modelos',
	                data: cantidades,
	                backgroundColor: coloresAleatorios,
	                hoverOffset: 4
	            }]
	        },
	        options: {
	            responsive: true,
	            plugins: {
	                title: {
	                    display: true,
	                    text: 'Total de unidades (Modelo)'
	                },
	                legend: {
	                    display: false
	                }
	            },
	            scales: {
	                x: {
	                    ticks: {
	                        autoSkip: false
	                    }
	                },
	                y: {
	                    beginAtZero: true,
	                    ticks: {
	                        precision: 0
	                    }
	                }
	            }
	        }
	    });		
	}

	function graficaVehiculosVendidos(){
		var venta_cliente = document.getElementById("venta_cliente").value;
		var venta_publico = document.getElementById("venta_publico").value;

		new Chart(document.getElementById('graficaVehiculosVendidos'), {
			type: 'doughnut',
			data: {
				labels: ['Vendidos Clientes: '+venta_cliente+' ', 'Vendidos publico:  '+venta_publico+' '],
				datasets: [{
					data: [venta_cliente, venta_publico],
					backgroundColor: [
						'rgb(91, 255, 86)',
						'rgb(42, 77, 100)',
					],
					hoverOffset: 4
				}]
			},
			options: {
				responsive: true,
				plugins: {
					title: {
						display: true,
						text: 'Vehiculos Vendidos'
					},
					legend: {
						position: 'bottom'
					}
				}
			}
		});		
	}

});