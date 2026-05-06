<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <title>Calculator</title>
</head>

<form action="{{ route('calculator') }}" method="post" class="container mt-5" style="border: 1px solid black; border-radius: 10px; padding: 20px; width: 30%; margin-left: auto;margin-right:auto">
    @csrf
    <input type="hidden" name="newCalc" value="{{ $newCalc ?? false }}">
    <div class="mb-3">
        <input type="text" name="display" value="{{ $display ?? '' }}" class="form-control text-end fs-4" placeholder="Enter your expression here..." readonly>
    </div>
        <div class="d-grid gap-2">
                <div class="btn-group">
                    <button type="submit" name="input" value="7" class="btn btn-outline-primary">7</button>
                    <button type="submit" name="input" value="8" class="btn btn-outline-primary">8</button>
                    <button type="submit" name="input" value="9" class="btn btn-outline-primary">9</button>
                    <button type="submit" name="input" value="/" class="btn btn-outline-warning">/</button>
                </div>

                <div class="btn-group" role="group">
                    <button type="submit" name="input" value="4" class="btn btn-outline-primary ">4</button>
                    <button type="submit" name="input" value="5" class="btn btn-outline-primary">5</button>
                    <button type="submit" name="input" value="6" class="btn btn-outline-primary">6</button>
                    <button type="submit" name="input"value="*" class="btn btn-outline-success">*</button>
                </div>

                <div class="btn-group">
                    <button type="submit" name="input" value="1" class="btn btn-outline-primary">1</button>
                    <button type="submit" name="input" value="2"  class="btn btn-outline-primary">2</button>
                    <button type="submit" name="input" value="3"  class="btn btn-outline-primary">3</button>
                    <button type="submit" name="input" value="-" class="btn btn-outline-warning">-</button>
                </div>

                <div class="btn-group">
                    <button type="submit"name="input" value="C"  class="btn btn-outline-danger">C</button>
                    <button type="submit"name="input" value="0"  class="btn btn-outline-primary">0</button>
                    <button type="submit"name="input" value="."  class="btn btn-outline-primary">.</button>
                    <button type="submit"name="input" value="+" class="btn btn-outline-primary">+</button>
            </div>

            <div class="d-grid">
                    <button type="submit" name="input" value="=" class="btn btn-outline-success mt-2">=</button>
                </div>
            </div>

            @if (isset($error)&& $error)
            <div class="alert alert-info">{{ $error }}</div>
            @endif

</form>
</div>



</body>
</html>
