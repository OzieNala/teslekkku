// Smooth reveal on scroll
(function() {
	const revealEls = document.querySelectorAll('.reveal');
	const io = new IntersectionObserver((entries) => {
		entries.forEach(e => {
			if (e.isIntersecting) {
				e.target.classList.add('visible');
				io.unobserve(e.target);
			}
		});
	}, { threshold: 0.12 });
	revealEls.forEach(el => io.observe(el));
})();

// Lightbox for gallery
(function() {
	const lb = document.getElementById('lightbox');
	if (!lb) return;
	const img = document.getElementById('lightbox-image');
	const cap = document.getElementById('lightbox-caption');
	const closeBtn = document.getElementById('lightbox-close');
	const items = document.querySelectorAll('.masonry-item img');
	function open(src, caption) {
		img.src = src;
		cap.textContent = caption || '';
		lb.classList.add('active');
		lb.setAttribute('aria-hidden', 'false');
		document.body.style.overflow = 'hidden';
	}
	function close() {
		lb.classList.remove('active');
		lb.setAttribute('aria-hidden', 'true');
		img.src = '';
		document.body.style.overflow = '';
	}
	items.forEach(i => {
		i.addEventListener('click', () => open(i.src, i.getAttribute('data-caption')));
	});
	closeBtn.addEventListener('click', close);
	lb.querySelector('.lightbox-backdrop').addEventListener('click', close);
	window.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
})();

// Scroll to top button + navbar scrolled effect
(function(){
	const btn = document.getElementById('backToTop');
	const navbar = document.querySelector('.navbar');
	if (!btn || !navbar) return;
	function onScroll(){
		const y = window.scrollY || document.documentElement.scrollTop;
		if (y > 300) btn.classList.add('show'); else btn.classList.remove('show');
		if (y > 20) navbar.classList.add('scrolled'); else navbar.classList.remove('scrolled');
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();
	btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
})();

// Scrollspy for active nav
(function(){
	const links = Array.from(document.querySelectorAll('.nav-right a[href^="#"]'));
	if (!links.length) return;
	const sections = links
		.map(a => ({ a, el: document.querySelector(a.getAttribute('href')) }))
		.filter(x => x.el);
	const io = new IntersectionObserver((entries) => {
		entries.forEach(entry => {
			const id = '#' + entry.target.id;
			const current = sections.find(s => '#' + s.el.id === id);
			if (!current) return;
			if (entry.isIntersecting) {
				links.forEach(l => l.classList.remove('active'));
				current.a.classList.add('active');
			}
		});
	}, { rootMargin: '-40% 0px -55% 0px', threshold: 0.01 });
	sections.forEach(s => io.observe(s.el));
})();

// Spotlight effect on hero
(function(){
	const hero = document.querySelector('.hero');
	if (!hero) return;
	hero.addEventListener('mousemove', (e) => {
		const rect = hero.getBoundingClientRect();
		const x = e.clientX - rect.left; const y = e.clientY - rect.top;
		hero.style.setProperty('--mx', x + 'px');
		hero.style.setProperty('--my', y + 'px');
	});
})();

// Gentle parallax on hero background
(function(){
	const bg = document.querySelector('.hero-bg');
	if (!bg) return;
	window.addEventListener('scroll', () => {
		const y = window.scrollY || document.documentElement.scrollTop;
		bg.style.transform = `scale(1.1) translateY(${y * -0.08}px)`;
	}, { passive: true });
})();

// Tilt effect for cards
(function(){
	const cards = document.querySelectorAll('.tilt');
	cards.forEach(card => {
		let enter = false;
		card.addEventListener('mouseenter', () => { enter = true; });
		card.addEventListener('mouseleave', () => { enter = false; card.style.transform = ''; });
		card.addEventListener('mousemove', (e) => {
			if (!enter) return;
			const r = card.getBoundingClientRect();
			const cx = r.left + r.width/2; const cy = r.top + r.height/2;
			const dx = (e.clientX - cx) / (r.width/2); // -1..1
			const dy = (e.clientY - cy) / (r.height/2);
			const rx = (-dy * 6).toFixed(2);
			const ry = (dx * 6).toFixed(2);
			card.style.transform = `perspective(700px) rotateX(${rx}deg) rotateY(${ry}deg)`;
		});
	});
})(); 