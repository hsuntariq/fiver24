 @php
    $categories = ['Design','Video Editing','Development','Networking','Marketing','Data','Finance','Photography']





@endphp
<x-layout>
    @include('seller.partials.seller-nav')


    {{-- main content --}}

    <div class="w-[90%] sm:w-[70%] md:1/2 xl:w-[45%] p-10 border border-gray-200 rounded-md mx-auto my-10">
        <div class="flex lg:flex-row flex-col relative gap-4">
            <div class="lg:w-1/3 w-full">
                <h4 class="text-black font-semibold">
                    Gig title
                </h4>
                <p class="text-gray-500">
                    As your Gig storefront, your <b>title is the most important place</b> to include keywords that buyers would likely use to search for a service like yours.
                </p>
            </div>
            <div class="lg:w-2/3 w-full border px-3 border-gray-200 relative">
                <span class="text-xl  text-gray-500 absolute font-bold w-max">I will</span>
                <textarea name="" rows="2" placeholder="do something i'm really good at" id="" class="rounded-md w-full border-0 text-xl title resize-none h-full indent-[50px] placeholder:text-xl placeholder:font-bold placeholder:text-gray-300 outline-0 focus:border-green-500 " cols="30" rows="10"></textarea>

                <p class="text-sm absolute start-0 hidden short text-red-500 -bottom-5 ">
                    Shorter titles attract more buyers
    
                </p>
                <p class="text-sm absolute end-0 -bottom-5 text-gray-500">
                    <span class="written-count">0</span> / 80 max
                </p>
            </div>
            
        </div>
        <div class="flex lg:flex-row flex-col my-5 items-center w-full gap-4">
            <div class="lg:w-1/3 w-full">
                <h4 class="text-black font-semibold">
                    Category
                </h4>
                <p class="text-gray-500">
                   Choose the category and sub-category most suitable for your Gig.
                </p>
            </div>
            <div class="flex gap-3 lg:w-2/3 w-full">
                <select name="" id="" class="border outline-0  focus:border-green-500  text-gray-500 uppercase p-2 rounded-md border-gray-300 w-full">
                    <option selected disabled class="">SELECT A CATEGORY</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item }}">
                            {{ $item }}
                        </option>
                    @endforeach
                </select>
                <select name="" id="" class="border outline-0  focus:border-green-500  text-gray-500 uppercase p-2 rounded-md border-gray-300 w-full">
                    <option selected disabled class="">SELECT A SUBCATEGORY</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item }}">
                            {{ $item }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex lg:flex-row flex-col my-5 items-center w-full gap-4">
            <div class="lg:w-1/3 w-full">
                <h4 class="text-black font-semibold">
                    Search tags
                </h4>
                <p class="text-gray-500">
                   Tag your Gig with buzz words that are relevant to the services you offer. Use all 5 tags to get found.
                </p>
            </div>
            <div class="gap-3 flex flex-col gap-3 lg:w-2/3 w-full">
                <h5 class=" font-semibold">
                    Positive keywords
                </h5>
                <p class="text-gray-400">
                    Enter search terms you feel your buyers will use when looking for your service.
                </p>
                <input type="text" class="w-full p-3 ourline-0 rounded-md focus:border-green-500 border border-gray-300">
            </div>
        </div>
    </div>


    <script>
    $('.title').on('keydown',function(e){
        let count = $(this).val().length
        if(count > 80){
            e.preventDefault()
            $('.short').removeClass('hidden')
        }else{
            $('.written-count').html(count)
        }
    })
    </script>

</x-layout>