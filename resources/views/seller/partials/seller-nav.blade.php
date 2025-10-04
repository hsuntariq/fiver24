@php
    $steps = ["Overview","Pricing","Description & FAQs","Requirements","Gallery","Publish"]
@endphp



<div class="fixed sidebar-underlay top-0 w-full transition-all duration-300 invisible min-h-screen bg-black/50 z-10">
    <div class="min-h-screen sidebar -translate-x-full transition-all duration-300 p-4 bg-white w-1/2 sm:w-1/3">
        <div class="flex gap-3 items-center">
            <i class="bi bi-person h-[50px] w-[50px] rounded-full bg-gray-200 flex justify-center items-center"></i>
            <div class="">
                <h5 class="text-xl font-semibold">
                    Username
                </h5>
                <p class="text-gray-500">
                    user@mail.com
                </p>
            </div>
        </div>
        <ul class="unstyled my-10 flex flex-col gap-4">
            <li class="p-3 hover:bg-gray-100 cursor-pointer rounded-md">Dashboard</li>
            <li class="p-3 hover:bg-gray-100 cursor-pointer rounded-md">My Business</li>
            <li class="p-3 hover:bg-gray-100 cursor-pointer rounded-md">Growth & Market</li>
            <li class="p-3 hover:bg-gray-100 cursor-pointer rounded-md">Analytics</li>
        </ul>
    </div>
</div>

<div class="container mx-auto flex justify-between p-3">
    <div class="flex items-center gap-2 lg:gap-10">
        <i class="bi cursor-pointer sidebar-btn bi-list block lg:hidden text-xl"></i>
        <img class="logo" src="/logo.svg">
        <ul  class='unstyled hidden lg:flex text-gray-500 text-lg gap-3'>
            <li>Dashboard</li>
            <li>My Buissness</li>
            <li>Growth & Marketing</li>
            <li>Analytics</li>
        </ul>
    </div>



    <div class="flex items-center text-xl gap-3">
        <i class="bi bi-bell"></i>
        <i class="bi bi-envelope"></i>
        <i class="bi bi-question"></i>
        <i class="bi bi-person"></i>
    </div>




</div>


<div class="container mx-auto flex justify-between items-center p-3">
    <ul class="flex flex-wrap items-center unstyled gap-4">
        @foreach ($steps as $key=>$item)
            <li class="flex steps text-gray-500 gap-2 items-center"> <span class="h-[20px] text-sm w-[20px] rounded-full flex justify-center items-center">{{ ++$key }}</span> {{ $item }} </li>
        @endforeach
    </ul>
    <button class="border border-gray-300 rounded-md py-1 px-4">
        Save
    </button>
</div>




<script>
    $('.sidebar-btn').on('click',function(){
        $('.sidebar-underlay').removeClass('invisible')
        $('.sidebar').removeClass('-translate-x-full')
    })
    $('.sidebar-underlay').on('click',function(){
        $('.sidebar-underlay').addClass('invisible')
        $('.sidebar').addClass('-translate-x-full')
    })


    $('.sidebar').click(function(e){
        e.stopPropagation()
    })



    $('.steps')[0].classList.add('text-black')
    $('.steps span')[0].classList.add('bg-green-500')
    $('.steps span')[0].classList.add('text-white')


</script>