<script src="https://cdn.tailwindcss.com"></script>
<nav class="bg-[#0A2340] shadow-lg py-4 px-8 sticky top-0 z-50 text-white">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <h1 class="text-2xl font-bold text-[#E89460]">Spoken English Hub</h1>

        <ul class="hidden md:flex items-center space-x-4">
            <li><a href="<?= base_url('/') ?>" class="px-4 py-2 rounded-lg hover:bg-[#E89460] hover:text-[#0A2340] font-semibold">Home</a></li>
            <li><a href="<?= base_url('/courses') ?>" class="px-4 py-2 rounded-lg hover:bg-[#E89460] hover:text-[#0A2340] font-semibold">Courses</a></li>
            <li><a href="<?= base_url('/tutors') ?>" class="px-4 py-2 rounded-lg hover:bg-[#E89460] hover:text-[#0A2340] font-semibold">Tutors</a></li>

            <?php if(session()->get('isLoggedIn') && session()->get('user_role') === 'admin'): ?>
                <li><a href="<?= base_url('dashboard/admin') ?>" class="px-4 py-2 rounded-lg hover:bg-[#E89460] hover:text-[#0A2340] font-semibold">Admin Dashboard</a></li>
            <?php elseif(session()->get('isLoggedIn') && session()->get('user_role') === 'user'): ?>
                <li><a href="<?= base_url('dashboard/user') ?>" class="px-4 py-2 rounded-lg hover:bg-[#E89460] hover:text-[#0A2340] font-semibold">User Dashboard</a></li>
            <?php endif; ?>

            <li class="relative">
                <button class="userBtn flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-[#E89460] hover:text-[#0A2340] font-semibold">
                    <span><?= esc(session()->get('user_name')) ?></span>
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <ul class="dropdownMenu hidden absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg text-[#0A2340] z-50">
                    <li><a href="<?= base_url('logout') ?>" class="block px-4 py-2 hover:bg-[#E89460] hover:text-white rounded-lg">Logout</a></li>
                </ul>
            </li>
        </ul>

        <button class="md:hidden text-white text-2xl" id="menu-btn">&#9776;</button>
    </div>

    <ul class="hidden flex-col md:hidden mt-4 space-y-2 px-4" id="menu">
        <li><a href="<?= base_url('/') ?>" class="block px-4 py-2 rounded-lg hover:bg-[#E89460] hover:text-[#0A2340] font-semibold">Home</a></li>
        <li><a href="<?= base_url('/courses') ?>" class="block px-4 py-2 rounded-lg hover:bg-[#E89460] hover:text-[#0A2340] font-semibold">Courses</a></li>

        <?php if(session()->get('isLoggedIn') && session()->get('user_role') === 'admin'): ?>
            <li><a href="<?= base_url('dashboard/admin') ?>" class="block px-4 py-2 rounded-lg hover:bg-[#E89460] hover:text-[#0A2340] font-semibold">Admin Dashboard</a></li>
        <?php elseif(session()->get('isLoggedIn') && session()->get('user_role') === 'user'): ?>
            <li><a href="<?= base_url('dashboard/user') ?>" class="block px-4 py-2 rounded-lg hover:bg-[#E89460] hover:text-[#0A2340] font-semibold">User Dashboard</a></li>
        <?php endif; ?>

        <li><a href="<?= base_url('logout') ?>" class="block px-4 py-2 bg-[#E89460] text-white rounded font-semibold">Logout</a></li>
    </ul>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.userBtn').forEach(btn=>{
        btn.addEventListener('click', function(){
            btn.nextElementSibling.classList.toggle('hidden');
        });
    });

    document.addEventListener('click', function(e){
        document.querySelectorAll('.dropdownMenu').forEach(menu=>{
            if(!menu.parentElement.contains(e.target)){
                menu.classList.add('hidden');
            }
        });
    });

    document.getElementById('menu-btn')?.addEventListener('click', function(){
        document.getElementById('menu').classList.toggle('hidden');
    });
});
</script>
