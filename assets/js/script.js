document.addEventListener('DOMContentLoaded', function() {
    const burger = document.querySelector('.burger');
    const navMenu = document.querySelector('nav ul');
    
    if (burger) {
        burger.addEventListener('click', function(e) {
            e.stopPropagation();
            navMenu.classList.toggle('open');
        });
        
        document.addEventListener('click', function(e) {
            if (!burger.contains(e.target) && !navMenu.contains(e.target)) {
                navMenu.classList.remove('open');
            }
        });
    }
    
    const filterBtns = document.querySelectorAll('.filter-btn');
    const serviceCards = document.querySelectorAll('.service-card');
    
    filterBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            const filter = btn.dataset.filter;
            serviceCards.forEach(function(card) {
                if (filter === 'all' || card.dataset.type === filter) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeIn 0.5s ease';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
    
    const tabBtns = document.querySelectorAll('.admin-tabs .tab-btn');
    const tableContainers = document.querySelectorAll('.table-container');
    
    if (tabBtns.length > 0) {
        tabBtns.forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const tabId = this.dataset.tab;
                console.log('Нажата вкладка:', tabId);
                
                tabBtns.forEach(function(b) {
                    b.classList.remove('active');
                });
                
                this.classList.add('active');
                
                tableContainers.forEach(function(container) {
                    container.style.display = 'none';
                });
                
                const target = document.getElementById(tabId);
                if (target) {
                    target.style.display = 'block';
                    console.log('Показан контейнер:', tabId);
                } else {
                    console.error('Контейнер не найден:', tabId);
                }
            });
        });
        
        tabBtns[0].click();
    }
    
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(function(input) {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (value[0] === '8') {
                    value = '7' + value.substring(1);
                }
                if (value[0] !== '7') {
                    value = '7' + value;
                }
                if (value.length > 11) {
                    value = value.slice(0, 11);
                }
                
                let formatted = '+7';
                if (value.length > 1) {
                    formatted += ' (' + value.slice(1, 4);
                }
                if (value.length > 4) {
                    formatted += ') ' + value.slice(4, 7);
                }
                if (value.length > 7) {
                    formatted += '-' + value.slice(7, 9);
                }
                if (value.length > 9) {
                    formatted += '-' + value.slice(9, 11);
                }
                e.target.value = formatted;
            } else {
                e.target.value = '';
            }
        });
    });
    
    const navLinks = document.querySelectorAll('.cabinet-nav a');
    const sections = document.querySelectorAll('.cabinet-section');
    
    navLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            navLinks.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
            
            const target = link.getAttribute('href').substring(1);
            sections.forEach(function(section) {
                if (section.id === target) {
                    section.style.display = 'block';
                } else {
                    section.style.display = 'none';
                }
            });
        });
    });
});

const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
`;
document.head.appendChild(style);

async function fetchPhones() {
    try {
        const response = await fetch('https://api-mobilespecs.azharimm.dev/latest');
        const data = await response.json();
        console.log('API данные:', data);
        return data;
    } catch (error) {
        console.error('Ошибка API:', error);
        return null;
    }
}