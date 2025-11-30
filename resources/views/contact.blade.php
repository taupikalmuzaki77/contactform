<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Contact Form</title>
</head>

<body>
    <div class="flex items-center justify-center min-h-screen">
        <div class="bg-white shadow-md p-5 rounded-lg w-fit max-w-2xl mx-auto border-2 border-black">
            @if (session()->has('success'))
                <div class="relative bg-[#D1E7DD] border border-black rounded-md p-4" id="alert">
                    <button class="absolute top-2 right-2 cursor-pointer"
                        onclick="document.getElementById('alert').style.display='none'"><svg
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd"
                                d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z"
                                clip-rule="evenodd" />
                        </svg></button>
                    <p>{{ session()->get('success') }}</p>
                </div>
            @endif
            @if ($errors->any())
                <div class="relative bg-[#F8D7DA] border border-black rounded-md p-4" id="alert">
                    <button onclick="document.getElementById('alert').style.display='none'"
                        class="absolute top-2 right-2 cursor-pointer"><svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd"
                                d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                    <p><strong>Whoops!</strong> Something went wrong.</p>
                    <ul class="list-disc px-8">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <h1 class="text-2xl font-bold text-center">Contact</h1>
            <br />
            <p>
                Apabila ada saran, masukan, pertanyaan, ataupun kerjasama,
                anda bisa hubungi saya melalui formulir dibawah:
            </p>
            <br>
            <form action="{{ route('contact.send') }}" method="post">
                @csrf
                <div class="flex flex-col gap-5">
                    <div class="text-center">
                        <input type="text" name="name" placeholder="Masukan nama anda" required
                            class="p-2 border border-gray-900 dark:border-gray-500 rounded-md bg-white w-full" />
                    </div>
                    <div class="text-center">
                        <input type="email" name="email" placeholder="Masukan email anda" autocomplete="off"
                            required
                            class="p-2 border border-gray-900 dark:border-gray-500 rounded-md bg-white w-full" />
                    </div>
                    <div class="text-center">
                        <textarea name="message" placeholder="Masukan pesan anda" required
                            class="p-2 border gray-900 dark:border-gray-500 rounded-md bg-white w-full h-60 "></textarea>
                    </div>
                    <div class="items-center justify-center flex">
                        <button type="submit"
                            class="cursor-pointer bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded-md">
                            Submit Form
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
