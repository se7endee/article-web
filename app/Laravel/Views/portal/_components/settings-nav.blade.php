   <div class="col-3">

       <nav class="side-nav" aria-label="Account sections">
           <a href="{{ route('portal.settings.profile') }}"
               class="side-link {{ request()->routeIs('portal.settings.profile') ? 'active' : '' }}">
               <i class="bi bi-person-circle"></i> Profile
           </a>

           <a href="{{ route('portal.settings.domain') }}"
               class="side-link {{ request()->routeIs('portal.settings.domain') ? 'active' : '' }}">
               <i class="bi bi-globe2"></i> Domain Path
           </a>

           <a href="{{ route('portal.settings.security') }}"
               class="side-link {{ request()->routeIs('portal.settings.security') ? 'active' : '' }}">
               <i class="bi bi-shield-lock"></i> Security
           </a>
       </nav>
   </div>
