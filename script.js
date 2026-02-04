// Sticky Header Effect
window.addEventListener('scroll', () => {
    const header = document.querySelector('header');
    if (window.scrollY > 50) {
        header.style.background = 'rgba(255, 255, 255, 0.95)';
        header.style.boxShadow = '0 5px 20px rgba(0,0,0,0.1)';
        header.style.padding = '10px 0';
    } else {
        header.style.background = '#ffffff';
        header.style.padding = '18px 0';
        header.style.boxShadow = 'none';
    }
});

// Reveal Elements on Scroll
const reveal = () => {
    const reveals = document.querySelectorAll('.card, .hero-content, .footer-box');
    reveals.forEach(el => {
        const windowHeight = window.innerHeight;
        const revealTop = el.getBoundingClientRect().top;
        const revealPoint = 150;

        if (revealTop < windowHeight - revealPoint) {
            el.style.opacity = "1";
            el.style.transform = "translateY(0)";
        }
    });
};

window.addEventListener('scroll', reveal);

// Add initial styles for reveal animation
document.querySelectorAll('.card, .footer-box').forEach(el => {
    el.style.opacity = "0";
    el.style.transform = "translateY(30px)";
    el.style.transition = "all 0.8s ease-out";
});


// Toggle Wishlist Heart Color
function toggleWishlist(btn) {
    btn.classList.toggle('active');
    btn.style.color = btn.classList.contains('active') ? 'red' : '#ccc';
}

// Show "Added to Bag" Toast
function addToBag(name) {
    const toast = document.getElementById("toast");
    toast.innerText = name + " added to bag!";
    toast.className = "toast show";
    setTimeout(() => { toast.className = toast.className.replace("show", ""); }, 3000);
}

// Open Quick View Modal
function openQuickView(name, img, price) {
    document.getElementById('modalTitle').innerText = name;
    document.getElementById('modalImg').src = img;
    document.getElementById('modalPrice').innerText = "$" + price;
    document.getElementById('quickViewModal').style.display = "block";
}

// Close Modal
function closeQuickView() {
    document.getElementById('quickViewModal').style.display = "none";
}

// Close modal if user clicks outside the box
window.onclick = function(event) {
    const modal = document.getElementById('quickViewModal');
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

function toggleMenu(menuId) {
  const menu = document.getElementById(menuId);
  const isVisible = menu.style.display === "block";
  menu.style.display = isVisible ? "none" : "block";
  
  // Optional: Change + to - logic
  event.currentTarget.querySelector('span').innerText = isVisible ? "+" : "-";
}

function filterProducts(category) {
  const products = document.querySelectorAll('.product-card');
  products.forEach(product => {
    if (product.getAttribute('data-category') === category) {
      product.style.display = "block";
    } else {
      product.style.display = "none";
    }
  });
}
function addToCart(pId, pName) {
    // 1. Send the request to cart.php
    fetch('cart.php?add=' + pId)
    .then(response => response.text()) // 2. Wait for the PHP script to finish
    .then(data => {
        // 3. Now redirect to show the "Added to Bag" message
        window.location.href = 'shop.php?added=' + encodeURIComponent(pName);
    })
    .catch(err => console.error("Error:", err));
}