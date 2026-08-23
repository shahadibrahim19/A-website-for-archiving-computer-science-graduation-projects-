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




 // ================= Activity Tabs =================

const tabButtons = document.querySelectorAll(".tab-btn");
const tabContents = document.querySelectorAll(".tab-content");

tabButtons.forEach(function(button) {

    button.addEventListener("click", function() {

        // Remove active from all buttons
        tabButtons.forEach(function(btn) {
            btn.classList.remove("active");
        });

        // Hide all tab contents
        tabContents.forEach(function(content) {
            content.classList.remove("active");
        });

        // Activate clicked button
        this.classList.add("active");

        // Get tab name
        const tabName = this.getAttribute("data-tab");

        // Show selected tab
        const selectedTab = document.getElementById(tabName);

        if (selectedTab) {
            selectedTab.classList.add("active");
        }

    });

});