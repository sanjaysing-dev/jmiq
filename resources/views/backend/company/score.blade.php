<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Score Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <div class ="test-name">
        <h2>{{$testName}}</h2>
    </div>
    <div class="header">
        <h3>{{$userName}} Test Score Report</h3>
        <p>Generated on: {{ date('F d, Y') }}</p>
    </div>

<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Question</th>
            <th>Type</th>
            <th>Your Answer</th>
            <th>Correct Answer</th>
            <th>Total Marks</th>
            <th>Given Marks</th>
        </tr>
    </thead>
    <tbody>
         @if($answers)        
         @foreach($answers as $a=>$ans)      
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{($ans->question_text) ??''}}</td>
                <td>
                    <span class="badge bg-info text-dark">
                        {{($ans->type) ??''}}
                    </span>
                </td>
                <td>
                        <span class="fw-bold text-success">
                            {{($ans->selected_option) ??''}}
                        </span>
                </td>
                
                <td>
                     {{($ans->correct_option) ??''}}
                </td>
                <td> {{($ans->question_marks) ??''}}</td>
                <td>
                    {{($ans->given_marks) ??''}}
                </td>

            </tr>
            @endforeach
            @endif
        
    </tbody>
</table>

</body>
</html>