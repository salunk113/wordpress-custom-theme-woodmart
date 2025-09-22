document.addEventListener("DOMContentLoaded", function(){
    const root = document.querySelector(".featured-products");
    if(!root) return;
  
    const tabs   = root.querySelectorAll(".fp-tab");
    const panels = root.querySelectorAll(".fp-tab-panel");
  
    function activate(tabKey){
      tabs.forEach(btn=>{
        const active = btn.dataset.fpTab === tabKey;
        btn.classList.toggle("is-active", active);
        btn.setAttribute("aria-selected", active ? "true" : "false");
      });
      panels.forEach(panel=>{
        panel.classList.toggle("is-active", panel.dataset.fpPanel === tabKey);
      });
    }
  
    tabs.forEach(btn=>{
      btn.addEventListener("click", ()=> activate(btn.dataset.fpTab));
    });
  });
  

  document.addEventListener("DOMContentLoaded", function(){
    const root = document.querySelector(".featured-products");
    if(!root) return;
  
    const tabs   = root.querySelectorAll(".fp-tab");
    const panels = root.querySelectorAll(".fp-tab-panel");
  
    // --- Tabs ---
    function activate(tabKey){
      tabs.forEach(btn=>{
        const active = btn.dataset.fpTab === tabKey;
        btn.classList.toggle("is-active", active);
        btn.setAttribute("aria-selected", active ? "true" : "false");
      });
      panels.forEach(panel=>{
        panel.classList.toggle("is-active", panel.dataset.fpPanel === tabKey);
      });
    }
    tabs.forEach(btn=> btn.addEventListener("click", ()=> activate(btn.dataset.fpTab)));
  
    // --- Slider with pagination ---
    panels.forEach(panel=>{
      const viewport = panel.querySelector(".fp-viewport");
      const grid     = panel.querySelector(".fp-grid");
      const prev     = panel.querySelector(".fp-prev");
      const next     = panel.querySelector(".fp-next");
  
      if (!viewport || !grid) return;
  
      const products = grid.querySelectorAll(".fp-product");
      const perPage  = 8; // show 8 products per slide
      const totalPages = Math.ceil(products.length / perPage);
      let currentPage = 0;
  
      // group products into pages
      function updateView(){
        products.forEach((p,i)=>{
          const pageIndex = Math.floor(i / perPage);
          p.style.display = (pageIndex === currentPage) ? "" : "none";
        });
        // update pagination dots
        pagination.querySelectorAll("button").forEach((dot,i)=>{
          dot.classList.toggle("is-active", i === currentPage);
        });
      }
  
      // arrows
      if(prev) prev.addEventListener("click", ()=>{
        currentPage = (currentPage - 1 + totalPages) % totalPages;
        updateView();
      });
      if(next) next.addEventListener("click", ()=>{
        currentPage = (currentPage + 1) % totalPages;
        updateView();
      });
  
      // pagination dots
      const pagination = document.createElement("div");
      pagination.className = "fp-pagination";
      for(let i=0; i<totalPages; i++){
        const dot = document.createElement("button");
        dot.addEventListener("click", ()=>{
          currentPage = i;
          updateView();
        });
        pagination.appendChild(dot);
      }
      panel.appendChild(pagination);
  
      updateView();
    });
  });
  