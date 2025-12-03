     @include('pages.header')
            <article>
                <h1>Home page</h1>
                <P>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ratione numquam dignissimos adipisci quis
                    ducimus amet temporibus? Libero quia ipsam eum, eius voluptatibus iusto laborum iure nostrum a id
                    illo, laudantium fuga ratione inventore vitae consectetur quaerat! Sapiente beatae tenetur
                    perspiciatis praesentium? Repellat veniam impedit dignissimos explicabo tempore! Ipsa, doloribus
                    aut?</P>
            </article>
@include('pages.sidebar')
@include('pages.footer')













{{-- @php
    $fruits=["one"=>"Apple","two"=>"Banan","three"=>"Orange","Four"=>"Grapes"];
@endphp

@include('pages.header',['NAME'=>$fruits])
<h1>Home page</h1>
@include('pages.footer') --}}















{{-- {{ 4 + 4 }}
{{ 'hello word!' }}

<br><br>
{{ "<h1> Ahmad shahab ! </h1>" }}



{!! '<h1> Ahmad shahab ! </h1>' !!}

{{-- {!! "<script>alert('Ahmad Shahab')</script>" !!} --}}

{{-- @php
   $Students=['Khalid','Mirwais','Ali','Wali']

@endphp

<ul>
    @foreach ($Students as $new)
  <li>{{ $new }}</li>
    @endforeach
{{-- </ul> --}}
{{-- <a href="{{ route('myContact') }}">Contact_Us</a> --}}
