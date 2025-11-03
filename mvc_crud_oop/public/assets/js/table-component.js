(function(){
  console.log("✅ JS loaded");
  const ajaxUrl = "/mvc_crud_oop/public/ajax/student_ajax.php";
  const tbody = () => document.querySelector("#data-table tbody");
  const modalEl = document.getElementById("studentModal");
  const modal = new bootstrap.Modal(modalEl);
  const toastArea = document.getElementById("toastArea");
  let state = { search:"", page:1, perPage:10, sort:null, dir:"ASC", editId:null };

  function toast(msg, type="success"){
    const icon = type==='success'?'bi-check-circle':(type==='danger'?'bi-x-circle':'bi-info-circle');
    const el = document.createElement('div');
    el.className=`toast align-items-center text-bg-${type} border-0`;
    el.innerHTML=`
      <div class="d-flex">
        <div class="toast-body"><i class="bi ${icon} me-2"></i>${msg}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>`;
    toastArea.appendChild(el);
    const t = new bootstrap.Toast(el,{delay:2500});
    t.show();
    el.addEventListener('hidden.bs.toast',()=>el.remove());
  }

  async function fetchData(){
    const params=new URLSearchParams({
      search:state.search,page:state.page,perPage:state.perPage,
      sort:state.sort||"",dir:state.dir
    });
    const res=await fetch(`${ajaxUrl}?${params}`);
    return await res.json();
  }

  function render(rows){
    const tb=tbody(); tb.innerHTML="";
    if(!rows || rows.length===0){
      tb.innerHTML=`<tr><td colspan="5" class="text-center text-secondary py-5">No data found</td></tr>`;
      return;
    }
    rows.forEach(r=>{
      tb.innerHTML+=`
        <tr>
          <td>${r.student_id}</td>
          <td>${r.fullname}</td>
          <td>${r.phone||''}</td>
          <td>${r.course_code||''}</td>
          <td class="text-center">
            <button class="btn btn-sm btn-outline-warning edit" data-id="${r.id}"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-sm btn-outline-danger del" data-id="${r.id}"><i class="bi bi-trash"></i></button>
          </td>
        </tr>`;
    });
  }

  function renderInfo(meta){
    document.getElementById("table-info").textContent =
      `Page ${meta.current_page} of ${meta.last_page} • Total: ${meta.total}`;
  }

  function renderPagination(meta){
    const nav=document.getElementById("pagination"); nav.innerHTML="";
    const totalPages=meta.last_page||1;
    for(let i=1;i<=totalPages;i++){
      const btn=document.createElement("button");
      btn.className=`page-btn btn btn-sm ${i===meta.current_page?'btn-primary':'btn-outline-secondary'}`;
      btn.textContent=i;
      btn.onclick=()=>{state.page=i;refresh();};
      nav.appendChild(btn);
    }
  }

  function refresh(){
    fetchData().then(res=>{
      render(res.data||[]);
      renderInfo(res);
      renderPagination(res);
    }).catch(()=>toast("Failed to load data","danger"));
  }

  document.querySelector("#data-table thead").addEventListener("click", e=>{
    const th=e.target.closest("th[data-sort]"); if(!th)return;
    const s=th.getAttribute("data-sort");
    state.sort===s?state.dir=(state.dir==="ASC"?"DESC":"ASC"):(state.sort=s,state.dir="ASC");
    refresh();
  });

  document.getElementById("global-search").addEventListener("input", e=>{
    state.search=e.target.value; state.page=1; refresh();
  });
  document.getElementById("per-page").addEventListener("change", e=>{
    state.perPage=Number(e.target.value); state.page=1; refresh();
  });

  document.getElementById("add-row-btn").addEventListener("click", ()=>{
    state.editId=null;
    document.getElementById("modalTitle").textContent="Add Student";
    document.getElementById("studentForm").reset();
    modal.show();
  });

  document.getElementById("saveStudent").addEventListener("click", async ()=>{
    const code=document.getElementById("student_code");
    const name=document.getElementById("student_name");
    const phone=document.getElementById("student_phone");
    const course=document.getElementById("student_course");

    const codeOk=/^[A-Z]{3}-\d{4}-\d{3}$/.test(code.value.trim());
    let valid=true;
    if(!codeOk){code.classList.add("is-invalid");valid=false;}else code.classList.remove("is-invalid");
    if(name.value.trim()===""){name.classList.add("is-invalid");valid=false;}else name.classList.remove("is-invalid");
    if(!valid)return;

    const fd=new FormData();
    fd.append("student_id",code.value.trim());
    fd.append("fullname",name.value.trim());
    fd.append("phone",phone.value.trim());
    fd.append("course_code",course.value.trim());
    fd.append("action",state.editId?"update":"create");
    if(state.editId) fd.append("id",state.editId);

    const res=await fetch(ajaxUrl,{method:"POST",body:fd});
    const data=await res.json();
    if(data.status==="success"){modal.hide();toast("Saved successfully!");refresh();}
    else toast("Error saving data","danger");
  });

  tbody().addEventListener("click", e=>{
    if(e.target.closest(".edit")){
      const tr=e.target.closest("tr");
      const tds=tr.querySelectorAll("td");
      state.editId=e.target.closest(".edit").dataset.id;
      document.getElementById("student_code").value=tds[0].textContent.trim();
      document.getElementById("student_name").value=tds[1].textContent.trim();
      document.getElementById("student_phone").value=tds[2].textContent.trim();
      document.getElementById("student_course").value=tds[3].textContent.trim();
      document.getElementById("modalTitle").textContent="Edit Student";
      modal.show();
    }

    if(e.target.closest(".del")){
      if(!confirm("Delete this student?"))return;
      const id=e.target.closest(".del").dataset.id;
      const fd=new FormData(); fd.append("action","delete"); fd.append("id",id);
      fetch(ajaxUrl,{method:"POST",body:fd})
      .then(r=>r.json())
      .then(d=>{
        if(d.status==="success"){toast("Deleted successfully!");refresh();}
        else toast("Error deleting","danger");
      });
    }
  });

  refresh();
})();
