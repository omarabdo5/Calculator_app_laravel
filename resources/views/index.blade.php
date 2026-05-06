<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>calculator</title>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <h2 class="text-center">Smpile Calculator</h2>

    @if(isset($result))
          <div class="alert alert-info mt-3 text-center">
              <strong>Result:</strong> {{ $result }}
          </div>
      @endif
    <form method="POST" class="text-center" >
        @csrf
        <input type="number" name="num1" >
        <input type="number" name="num2"><br><br>
        <button type="submit"   class="btn btn-outline-primary " formaction="/add" >+</button>
        <button type="submit"  class="btn btn-outline-warning " formaction="/subtract">-</button>
        <button type="submit"  class="btn btn-outline-success" formaction="/multiply">*</button>
        <button type="submit"  class="btn btn-outline-danger" formaction="/divide">/</button>
    </form>
</body>
</html>
