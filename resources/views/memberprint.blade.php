@extends('layouts.card')

@section('card.content')

<!-- Begin page -->
<main class="h-100">

  <!-- main page content -->
  <div class="main-container container pt-0">
    <div class="card shadow-sm mb-4">
      <div class="card-header">
        <div class="row">
          @foreach($profile as $item)
          <div class="col-auto">
            <figure class="avatar avatar-60 rounded-10">
              <img src="{{ '../' . $item->photomember }}" alt="pict">
            </figure>
          </div>

          <div class="col align-self-center">
            <h3 class="col px-0 align-self-center text-color-theme">{{ $item->namemember }}</h3>
            <p class="text-muted ">{{ $item->phone1 }} {{ $item->email }}<br>
              Reg. {{ $item->numbermember }}
            </p>

          </div>
          @endforeach
          <div class="col align-self-center">
            <div class="col-12 col-md-6 col-lg-6">
              <div class="form-group form-floating  mb-6">
                <h6 class="mb-1">Gender / Blood Type</h6>
                <p class="text-muted small">{{ $profile[0]->namegender }} / {{ $profile[0]->nameblood }} ({{ ($profile[0]->isallowasblooddonor) ? 'YES' : 'No' }})</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card shadow-sm mb-4">
        <div class="col-12 col-md-12  mb-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.98940833525!2d98.68327007603848!3d3.5899038502829654!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x303131b6de81da59%3A0x27f66a7f16ac3ecd!2sPusat%20Pasar!5e0!3m2!1sid!2sid!4v1689736280056!5m2!1sid!2sid" style="width:100%;height:200px;"></iframe>
              <!-- <iframe src="https://www.map.org{$profile[0]->latitude}},{{$profile[0]->longitude}}&hl=es;z=14&amp;output=embed" style="width:100%;height:200px;"></https:> -->
              <div class="row" style="margin-top:10px;">
                <div class="col-12 col-md-6 col-lg-4">
                  <div class="form-group form-floating  mb-3">
                    <h6 class="mb-1">Home Address / ZIP Code</h6>
                    <p class="text-muted small">{{ $profile[0]->address }} / Kode Pos: {{ $profile[0]->zipcode }}</p>

                    <h6 class="mb-1">Google Address</h6>
                    <p class="text-muted small">{{ $profile[0]->addressgoogle }}<br>Cord: {{ $profile[0]->latitude }},{{ $profile[0]->longitude }}</p>
                  </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                  <div class="form-group form-floating  mb-3">
                    <h6 class="mb-1">City / Province / Country</h6>
                    <p class="text-muted small">{{ $profile[0]->namecityaddress }} / {{ $profile[0]->nameprovinceaddress }} / {{ $profile[0]->nameprovinceaddress }}</p>

                    <h6 class="mb-1">Remark to Reach Location</h6>
                    <p class="text-muted small">{{ $profile[0]->addressremark }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card shadow-sm mb-4">
        <div class="card-body">
          <div class="row">
            @foreach($expertise as $item)
            <div class=" col-4 col-md-6 col-lg-4">
              <div class="form-group form-floating  mb-3">
                <h6 class="mb-1">Expertise Name</h6>
                <p class="text-muted small">{{ $item->nameexpertise }}</p>
              </div>
            </div>
            <div class="col-8 col-md-6 col-lg-4">
              <div class="form-group form-floating  mb-3">
                <h6 class="mb-1">Remark</h6>
                <p class="text-muted small">{{ $item->noteexpertise }}</p>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card shadow-sm mb-4">
        <div class="card-body">
          @foreach($commission as $item)
          <div class="row">
            <div class="col-4 col-md-6 col-lg-4">
              <div class="form-group form-floating  mb-3">
                <h6 class="mb-1">Commission Name</h6>
                <p class="text-muted small">{{ $item->namecommission }}</p>
              </div>
            </div>
            <div class="col-4 col-md-6 col-lg-4">
              <div class="form-group form-floating  mb-3">
                <h6 class="mb-1">Period / Still Here</h6>
                <p class="text-muted small">{{ $item->yearfrom }} - {{ $item->yearto }} / {{ ($item->iscurrentlyhere) ? 'YES' : 'No' }}</p>
              </div>
            </div>
            <div class="col-4 col-md-6 col-lg-4">
              <div class="form-group form-floating  mb-3">
                <h6 class="mb-1">Remark</h6>
                <p class="text-muted small">{{ $item->notemembercommission }}</p>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    @foreach($ministry as $item)
    <div class="row h-100 mb-2">
      <div class="col-12">
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1">Ministry Name</h6>
                  <p class="text-muted small">{{ $item->nameministry }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1">Period / Still Here</h6>
                  <p class="text-muted small">{{ $item->datein }} - {{ $item->dateout }} / {{ ($item->iscurrentlyhere) ? 'YES' : 'No' }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1">Remark</h6>
                  <p class="text-muted small">{{ $item->notememberministry }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    @endforeach


    @foreach($education as $item)

    <div class="row h-100 mb-2">
      <div class="col-12">
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1">Education Level</h6>
                  <p class="text-muted small">{{ $item->nameeducation }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1">School Name</h6>
                  <p class="text-muted small">{{ $item->nameuniversity }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1">Note School</h6>
                  <p class="text-muted small">{{ $item->noteuniversity }}</p>

                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1">Year From</h6>
                  <p class="text-muted small">{{ $item->yearfrom }}</p>

                </div>
              </div>
              <div class="col-8 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1">Year To</h6>
                  <p class="text-muted small">{{ $item->yearto }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1">Is Overseas</h6>
                  <p class="text-muted small">{{ $item->isoverseas ? 'YES' : 'NO' }}</p>
                </div>
              </div>
              <div class="col-8 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1">Is Currently Here</h6>
                  <p class="text-muted small">{{ $item->iscurrentlyhere ? 'YES' : 'NO' }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    @endforeach


    @foreach($profile as $item)
    <div class="row h-100 mb-2">
      <div class="col-12">
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Email</h6>
                  <p class="text-muted small">{{ $item->email }}</p>
                </div>
              </div>
              <div class="col-8 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 for="names">Mobile 1 (Enabled WA)</h6>
                  <p class="text-muted small">{{ $item->phone1 }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 for="names">Mobile 2</h6>
                  <p class="text-muted small">{{ $item->phone2 }}</p>
                </div>
              </div>
              <div class="col-8 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 for="names">Fixed Line (Home)</h6>
                  <p class="text-muted small">{{ $item->phone3 }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    @endforeach

    @foreach($profile as $item)
    <div class="row h-100 mb-2">
      <div class="col-12">
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Member Status</h6>
                  <p class="text-muted small">{{ $item->namestatusmember }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Family Status</h6>
                  <p class="text-muted small">{{ $item->namestatusfamily }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Marrital Status</h6>
                  <p class="text-muted small">{{ $item->namestatusmarriage }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Date of Marriage</h6>
                  <p class="text-muted small">{{ $item->datemarriage }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Father's Name</h6>
                  <p class="text-muted small">{{ $item->namefather }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Mother's Name</h6>
                  <p class="text-muted small">{{ $item->namemother }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Spouse's Name</h6>
                  <p class="text-muted small">{{ $item->namespouse }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Old Family Code</h6>
                  <p class="text-muted small">{{ $item->familycodeold }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Current Family Code</h6>
                  <p class="text-muted small">{{ $item->familycodecurrent }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    @endforeach

    @foreach($profile as $item)
    <div class="row h-100 mb-2">
      <div class="col-12">
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Facebook</h6>
                  <p class="text-muted small">{{ $item->facebook }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Twitter</h6>
                  <p class="text-muted small">{{ $item->twitter }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Instagram</h6>
                  <p class="text-muted small">{{ $item->email }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Tik Tok</h6>
                  <p class="text-muted small">{{ $item->tiktok }}</p>
                </div>
              </div>
              <div class="col-8 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Linkedin</h6>
                  <p class="text-muted small">{{ $item->linkedin }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    @endforeach

    @foreach($occupation as $item)
    <div class="row h-100 mb-4">
      <div class="col-12">
        <div class="card shadow-sm mb-8">
          <div class="card-body">
            <div class="row">
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Occupation</h6>
                  <p class="text-muted small">{{ $item->nameoccupation }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Company Name</h6>
                  <p class="text-muted small">{{ $item->namecompany }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Note Occupation</h6>
                  <p class="text-muted small">{{ $item->noteoccupation }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Year From</h6>
                  <p class="text-muted small">{{ $item->yearfrom }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Year To</h6>
                  <p class="text-muted small">{{ $item->yearto }}</p>
                </div>
              </div>
              <div class="col-4 col-md-6 col-lg-4">
                <div class="form-group form-floating  mb-3">
                  <h6 class="mb-1" for="names">Is Currently Here</h6>
                  <p class="text-muted small">{{ $item->iscurrentlyhere ? 'YES' : 'NO' }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    @endforeach


    @foreach ($profile as $item)
    <div class="col-12">
      <div class="card shadow-sm mb-4">
        <div class="card-body">
          <div class="row">
            <div class="col-4 col-md-6 col-lg-4">
              <div class="form-group form-floating  mb-3">
                <h6 class="mb-1" for="names">RFID Code</h6>
                <p class="text-muted small">{{ $item->codemember }}</p>
              </div>
            </div>
            <div class="col-4 col-md-6 col-lg-4">
              <div class="form-group form-floating  mb-3">
                <h6 class="mb-1" for="names">Age Group</h6>
                <p class="text-muted small">{{ $item->namelevel }}</p>
              </div>
            </div>
            <div class="col-4 col-md-6 col-lg-4">
              <div class="form-group form-floating  mb-3">
                <h6 class="mb-1" for="names">Institution Origin</h6>
                <p class="text-muted small">{{ $item->namechurch }}</p>
              </div>
            </div>
            <div class="col-4 col-md-6 col-lg-4">
              <div class="form-group form-floating  mb-3">
                <h6 class="mb-1" for="names">Commission Name</h6>
                <p class="text-muted small">{{ $item->namefield }}</p>
              </div>
            </div>
            <div class="col-8 col-md-6 col-lg-4">
              <div class="form-group form-floating  mb-3">
                <h6 class="mb-1" for="names">Termination Status</h6>
                <p class="text-muted small">{{ $item->nametermination }}</p>
              </div>
            </div>
            <div class="col-4 col-md-6 col-lg-4">
              <div class="form-group form-floating  mb-3">
                <h6 class="mb-1" for="names">Is User Commission</h6>
                <p class="text-muted small">{{ $item->isusercommission ? 'YES' : 'NO'}}</p>
              </div>
            </div>
            <div class="col-8 col-md-6 col-lg-4">
              <div class="form-group form-floating  mb-3">
                <h6 class="mb-1" for="names">Is Currently Here</h6>
                <p class="text-muted small">{{ $item->isactivated ? 'YES' : 'NO' }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    @endforeach

</main>
@endsection
@section('script')
<script>
  window.print();
</script>

@endsection