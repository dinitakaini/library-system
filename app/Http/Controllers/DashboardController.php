<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Category;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $title = 'Library System';
        $description = 'Simple Library Information System';

        $totalBooks = Book::count();
        $totalMembers = Member::count();
        $totalCategories = Category::count();
        $totalLoans = Loan::count();

        return view('dashboard.index', compact(
            'title',
            'description',
            'totalBooks',
            'totalMembers',
            'totalCategories',
            'totalLoans'
        ));
    }
}
