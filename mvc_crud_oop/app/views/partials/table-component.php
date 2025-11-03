<div id="table-root">
  <div style="margin-bottom:8px;">
    <input id="global-search" placeholder="Search..." />
    <select id="per-page">
      <option value="5">5</option>
      <option value="10" selected>10</option>
      <option value="25">25</option>
    </select>
    <button id="add-row-btn">Add Student</button>
  </div>
  <table id="data-table">
    <thead>
      <tr>
        <th data-sort="student_id">Student ID</th>
        <th data-sort="fullname">Fullname</th>
        <th data-sort="phone">Phone</th>
        <th data-sort="course_code">Course</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
  <div id="pagination"></div>
</div>
