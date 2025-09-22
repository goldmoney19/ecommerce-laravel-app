
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title></title>
    <style>

.login_row{
    height: 600px;
    border: none;
    width: 100%;
    margin: auto;
    align-items: center;
}

.login_col{
width: 40%;
    margin: auto;
    border: none;
    height: 450px;
/*  box-shadow: 1px 1px 1px 1px grey;*/
  border-radius: 11px;
  margin-top: 100px;
}


.login_email{

    border: none;

}


.login_button{

    width: 50%;
margin: auto;
}


 @media screen and (max-width:1000px){


.login_row{
    height: 600px;
    border: none;
    width: 100%;
    margin: auto;
    align-items: center;
}

.login_col{
width: 100%;
    margin: auto;
    border: none;
    height: 530px;
/*  box-shadow: 1px 1px 1px 1px grey;*/
  border-radius: 11px;
  margin-top: 40px;
}


.login_email{

    border: none;

}


.login_button{

    width: 100%;


}


.login_button2{

    width: 20%;
margin: auto;
align-self: center;
}


 }


    </style>
</head>
<body>
    
    <div class="container-fluid">

        <div class="row login_row" >
            <div class="col-sm-12 login_col">

                   <p style="font-size: 55px;padding:0px;margin: 0px;text-align: center;border:none;font-family: chiller;margin-top: 0px;"><a href="/" style="text-decoration:none">Stores</a>
                     <p style="font-size: 13px;padding-bottom:0px;margin: 0px;text-align: center;border: none;font-family: Lucida Handwriting, serif;">Your Beauty accessories Shop</p>

                 </p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full form-control" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full form-control" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full form-control"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full form-control"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <button class="form-control login_button btn btn-outline-dark">
                {{ __('Sign up') }}
            </button>
        </div>
    </form>


<br>
      <!-- <span style="margin-left: 50px;">Already have an account? </span><button class="ms-3 form-control login_button2 btn btn-outline-success btn-sm">
              <a href="{{route('login')}}" style="text-decoration:none;color:black;"> {{ __('Sign in') }} </a>
            </button> -->
</div>
</div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>