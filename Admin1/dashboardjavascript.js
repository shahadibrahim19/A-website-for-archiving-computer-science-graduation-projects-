

let list = document.querySelectorAll(".navigation li");

function activeLink() {
list.forEach((item) => {
item.classList.remove("hovered");
});
this.classList.add("hovered");
}

list.forEach((item) => item.addEventListener("mouseover", activeLink));

// Menu Toggle
let toggle = document.querySelector(".toggle");
let navigation = document.querySelector(".navigation");
let main = document.querySelector(".main");

toggle.onclick = function () {
navigation.classList.toggle("active");
main.classList.toggle("active");
};

function openModal(side){
  const sideModal = document.querySelector('.sideModal');
  if(sideModal){
      sideModal.classList.add('sideModal--open');        
  }
}
function closeModal(){
  const sideModal = document.querySelector('.sideModal');
  if(sideModal){
      sideModal.classList.remove('sideModal--open');
  }
}
document.addEventListener("click", function (event) {
    if (
        window.innerWidth <= 768 &&
        navigation.classList.contains("active") &&
        !navigation.contains(event.target) &&
        !toggle.contains(event.target)
    ) {
        navigation.classList.remove("active");
        main.classList.remove("active");
    }
});




const ctx = document.getElementById('activityChart');

new Chart(ctx, {
    type: 'bar',

    data: {
        labels: ['S', 'M', 'T', 'W', 'T', 'F', 'S'],

        datasets: [
            {
                label: 'Download Projects',
                data: [800, 580, 900, 500, 750, 300, 300],
                backgroundColor: '#6955E8',
                borderRadius: 5,
                barThickness: 16,
                categoryPercentage: 0.7,
                barPercentage: 0.9
            },
            {
                label: 'Published Projects',
                data: [700, 580, 820, 300, 750, 300, 1000],
                backgroundColor: '#68A9E8',
                borderRadius: 5,
                barThickness: 16,
                categoryPercentage: 0.7,
                barPercentage: 0.9
            }
        ]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: true,
                position: 'bottom',

                labels: {
                    usePointStyle: true,
                    pointStyle: 'circle',
                    boxWidth: 8,
                    padding: 12,
                    font: {
                        size: 10
                    }
                }
            }
        },

        scales: {
            x: {
                grid: {
                    display: false
                },

                ticks: {
                    font: {
                        size: 11
                    }
                }
            },

            y: {
                beginAtZero: true,
                max: 1000,

                ticks: {
                    stepSize: 200,
                    font: {
                        size: 10
                    }
                },

                grid: {
                    color: '#e5e5e5'
                }
            }
        }
    }
});

 
const ctx2 = document.getElementById("pie-legend");

if (ctx2) {
    new Chart(ctx2, {
        type: "doughnut",

        data: {
            labels: [
                'Artificial Intelligence',
                'Web Development',
                'Mobile App Development',
                'Internet of Things',
                'Data Science'
            ],

            datasets: [{
                data: [75, 35, 90, 15, 35],

                backgroundColor: [
                    '#e56b9a',
                    '#a45de5',
                    '#7255e8',
                    '#f3a6c2',
                    '#3eb8b5'
                ],

                borderWidth: 0,
                 borderRadius: 8,
                hoverOffset: 4,
                spacing: 8
            }]
        },

        options: {
            responsive: true,

            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
}




 function openModal() {
        document.getElementById("myModal").style.display = "block";
                           }
         function closeModal() {
        document.getElementById("myModal").style.display = "none";
                     }
     