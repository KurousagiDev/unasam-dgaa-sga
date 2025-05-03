<aside class="sidebar">
   <div class="sidebar__inner scrollable-content">


      <!-- This element is only visible when sidebar Stick mode is active. -->
      <div class="sidebar__stuck align-items-center mb-3 px-3">
         <button type="button" class="sidebar-toggler btn-close btn-lg rounded-circle" aria-label="Close"></button>
         <p class="m-0 text-danger fw-bold">&lt;= Close the sidebar</p>
      </div>

      @yield('aside')

   </div>
</aside>